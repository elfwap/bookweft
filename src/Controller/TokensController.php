<?php
namespace App\Controller;

use Cake\Controller\Controller;

class TokensController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
    }

    public function shop()
    {
        // Display token packages
    }

    public function purchase()
    {
        if (!$this->request->is('post')) {
            throw new \Cake\Http\Exception\MethodNotAllowedException();
        }

        $user = $this->Authentication->getIdentity();
        if (!$user) {
            return $this->response->withStatus(401);
        }

        $package = $this->request->getData('package');
        $packages = [
            'small' => ['tokens' => 100, 'price' => 4.99],
            'medium' => ['tokens' => 500, 'price' => 19.99],
            'large' => ['tokens' => 1200, 'price' => 39.99],
        ];

        if (!isset($packages[$package])) {
            return $this->response->withStatus(400);
        }

        $selectedPackage = $packages[$package];
        
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => "{$selectedPackage['tokens']} Tokens"
                        ],
                        'unit_amount' => (int)($selectedPackage['price'] * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => env('APP_URL') . '/tokens/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => env('APP_URL') . '/tokens/cancel',
                'metadata' => [
                    'user_id' => $user->id,
                    'tokens' => $selectedPackage['tokens'],
                    'package' => $package
                ]
            ]);

            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['sessionId' => $session->id]));

        } catch (\Exception $e) {
            return $this->response->withStatus(500)->withType('application/json')
                ->withStringBody(json_encode(['error' => $e->getMessage()]));
        }
    }

    public function success()
    {
        $sessionId = $this->request->getQuery('session_id');
        if (!$sessionId) {
            return $this->redirect(['action' => 'shop']);
        }

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        $session = \Stripe\Checkout\Session::retrieve($sessionId);
        
        $this->set(compact('session'));
    }

    public function cancel()
    {
        // Payment cancelled
    }

    public function webhook()
    {
        if (!$this->request->is('post')) {
            throw new \Cake\Http\Exception\MethodNotAllowedException();
        }

        $payload = file_get_contents('php://input');
        $sig = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sig,
                env('STRIPE_WEBHOOK_SECRET')
            );

            if ($event->type === 'checkout.session.completed') {
                $session = $event->data->object;
                
                $usersTable = $this->getTableLocator()->get('Users');
                $user = $usersTable->findById($session->metadata->user_id)->first();

                if ($user) {
                    $usersTable->addTokens(
                        $user->id,
                        (int)$session->metadata->tokens,
                        'purchase',
                        "Purchased {$session->metadata->tokens} tokens"
                    );
                }
            }

            return $this->response->withStatus(200);

        } catch (\Exception $e) {
            return $this->response->withStatus(400);
        }
    }

    public function ledger()
    {
        $user = $this->Authentication->getIdentity();
        if (!$user) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $ledgersTable = $this->getTableLocator()->get('TokenLedgers');
        
        $ledger = $this->paginate($ledgersTable->find()
            ->where(['user_id' => $user->id])
            ->orderBy(['created_at' => 'DESC']));

        $this->set(compact('ledger'));
    }
}
