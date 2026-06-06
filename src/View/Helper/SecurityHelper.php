<?php
namespace App\View\Helper;

use Cake\View\Helper;

class SecurityHelper extends Helper
{
    public function sanitizeContent($content)
    {
        $allowed = '<p><br><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><a>';
        return strip_tags($content, $allowed);
    }

    public function verifyAdCallback($adNetwork, $userId, $signature, $payload)
    {
        $secret = match($adNetwork) {
            'google' => env('GOOGLE_AD_SECRET'),
            'custom' => env('CUSTOM_AD_SECRET'),
            default => null
        };

        if (!$secret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expectedSignature, $signature);
    }

    public function generateTransactionToken()
    {
        return bin2hex(random_bytes(32));
    }

    public function checkRateLimit($userId, $action, $limit = 10, $timeWindow = 3600)
    {
        $cacheKey = "ratelimit_{$userId}_{$action}";
        $cache = \Cake\Cache\Cache::read($cacheKey);
        
        if ($cache === false) {
            \Cake\Cache\Cache::write($cacheKey, 1, $timeWindow);
            return true;
        }

        if ($cache >= $limit) {
            return false;
        }

        \Cake\Cache\Cache::increment($cacheKey);
        return true;
    }
}
