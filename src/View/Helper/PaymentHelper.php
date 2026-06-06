<?php
namespace App\View\Helper;

use Cake\View\Helper;

class PaymentHelper extends Helper
{
    public function formatTokens($amount)
    {
        $usdAmount = $amount * env('TOKENS_TO_USD_RATE', 0.01);
        return number_format($amount) . " tokens (\$" . number_format($usdAmount, 2) . ")";
    }

    public function calculatePayout($tokens)
    {
        return $tokens * env('TOKENS_TO_USD_RATE', 0.01);
    }

    public function formatUSD($amount)
    {
        return '$' . number_format($amount, 2);
    }

    public function getPackages()
    {
        return [
            'small' => [
                'name' => 'Starter',
                'tokens' => 100,
                'price' => 4.99,
                'bonus' => 0
            ],
            'medium' => [
                'name' => 'Standard',
                'tokens' => 500,
                'price' => 19.99,
                'bonus' => 50
            ],
            'large' => [
                'name' => 'Premium',
                'tokens' => 1200,
                'price' => 39.99,
                'bonus' => 200
            ]
        ];
    }
}
