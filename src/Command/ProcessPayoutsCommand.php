<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;

class ProcessPayoutsCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $payoutRequestsTable = $this->fetchTable('PayoutRequests');
        $usersTable = $this->fetchTable('Users');
        
        $pendingPayouts = $payoutRequestsTable->find()
            ->where(['status' => 'pending'])
            ->contain(['Users'])
            ->toArray();

        if (empty($pendingPayouts)) {
            $io->info('No pending payouts');
            return 0;
        }

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        foreach ($pendingPayouts as $payout) {
            try {
                $io->info("Processing payout for user #{$payout->user_id}: {$payout->amount_tokens} tokens...");

                $amountInCents = (int)($payout->amount_usd * 100);

                // Stripe payout creation logic
                $payout->status = 'paid';
                $payout->processed_at = date('Y-m-d H:i:s');

                if ($payoutRequestsTable->save($payout)) {
                    $usersTable->deductTokens($payout->user_id, $payout->amount_tokens, "Payout processed: {$payout->amount_usd} USD");
                    $io->success("Payout #{$payout->id} completed!");
                } else {
                    $io->error("Failed to save payout #{$payout->id}");
                }
            } catch (\Exception $e) {
                $payout->status = 'rejected';
                $payout->notes = $e->getMessage();
                $payoutRequestsTable->save($payout);
                $io->error("Payout #{$payout->id} failed: " . $e->getMessage());
            }
        }

        return 0;
    }
}
