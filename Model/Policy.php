<?php
/**
 * SMCstylus Google Captcha – Model/Policy.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;

final class Policy
{
    public const FORMS = [
        'customer_login' => 'Customer login', 'customer_create' => 'Customer registration',
        'customer_forgot_password' => 'Forgot password', 'customer_reset_password' => 'Reset password',
        'customer_edit' => 'Edit customer account', 'newsletter' => 'Newsletter subscription',
        'contact' => 'Contact form', 'product_review' => 'Product reviews', 'place_order' => 'Place order',
        'sendfriend' => 'Email a friend', 'wishlist' => 'Share wishlist',
        'blog_comments' => 'Blog comments and replies',
    ];
    public const ROUTES = [
        'customer/account/loginpost' => 'customer_login', 'customer/ajax/login' => 'customer_login',
        'customer/account/createpost' => 'customer_create', 'customer/account/forgotpasswordpost' => 'customer_forgot_password',
        'customer/account/resetpasswordpost' => 'customer_reset_password', 'customer/account/editpost' => 'customer_edit',
        'newsletter/subscriber/new' => 'newsletter', 'contact/index/post' => 'contact',
        'review/product/post' => 'product_review', 'sendfriend/product/sendmail' => 'sendfriend',
        'wishlist/index/send' => 'wishlist',
    ];

    public static function localHostname(string $host): bool
    {
        $host = strtolower(trim($host, '[]'));
        return $host === 'localhost' || str_ends_with($host, '.localhost') || $host === '127.0.0.1' || $host === '::1';
    }

    public static function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $value) ?: []), 'strlen'));
    }

    public static function matches(string $path, string $pattern): bool
    {
        $path = trim(rawurldecode(explode('?', $path, 2)[0]), '/');
        $pattern = trim($pattern, '/');
        return $pattern !== '' && preg_match('~^' . str_replace('\\*', '[^?]*', preg_quote($pattern, '~')) . '$~iD', $path) === 1;
    }

    public static function whitelisted(string $ip, string $entries): bool
    {
        $packed = @inet_pton($ip);
        if ($packed === false) { return false; }
        foreach (self::lines($entries) as $entry) {
            if (@inet_pton($entry) === $packed) { return true; }
        }
        return false;
    }

    public static function validResponse(array $result, string $host, string $action, bool $v3, float $threshold, int $now): bool
    {
        // Google may return success=true on quota exhaustion: errors must always win.
        if (($result['success'] ?? null) !== true || !empty($result['error-codes']) || !empty($result['error'])) { return false; }
        if (!is_string($result['hostname'] ?? null) || strtolower(rtrim($result['hostname'], '.')) !== strtolower(rtrim($host, '.'))) { return false; }
        $issued = is_string($result['challenge_ts'] ?? null) ? strtotime($result['challenge_ts']) : false;
        if ($issued === false || $issued > $now + 5 || $now - $issued > 120) { return false; }
        if (!$v3) { return true; }
        $score = $result['score'] ?? null;
        return ($result['action'] ?? null) === $action && (is_int($score) || is_float($score))
            && $score >= $threshold && $score <= 1.0 && $score >= 0.0;
    }
}
