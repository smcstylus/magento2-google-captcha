<?php
/**
 * SMCstylus Google Captcha – Model/Verifier.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;

class Verifier
{
    private bool $technicalFailure = false;
    public function isTechnicalFailure(): bool { return $this->technicalFailure; }
    public function __construct(private Config $config, private Exemption $exemption, private \Magento\Framework\HTTP\Client\CurlFactory $curlFactory) {}

    public function verify($token, string $key): bool
    {
        $this->technicalFailure = false;
        if ($this->exemption->allowed()) { return true; }
        if (!is_string($token) || $token === '' || strlen($token) > 8192) { return false; }
        try {
            $secret = $this->config->secret();
            if ($secret === '' || $this->config->siteKey() === '') { $this->technicalFailure = true; return false; }
            $curl = $this->curlFactory->create();
            $curl->setOptions([CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 5, CURLOPT_FOLLOWLOCATION => false]);
            $curl->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => $secret, 'response' => $token]);
            if ($curl->getStatus() !== 200) { $this->technicalFailure = true; return false; }
            $body = $curl->getBody();
            if (strlen($body) > 16384) { $this->technicalFailure = true; return false; }
            $result = json_decode($body, true, 16, JSON_THROW_ON_ERROR);
            $codes = is_array($result) && is_array($result['error-codes'] ?? null) ? $result['error-codes'] : [];
            $this->technicalFailure = !is_array($result) || !empty($result['error']) || (bool)array_diff($codes, ['missing-input-response', 'invalid-input-response', 'timeout-or-duplicate']);
            return is_array($result) && Policy::validResponse($result, $this->config->hostname(), $this->config->action($key),
                $this->config->type() === 'recaptcha_v3', (float)$this->config->get('setup/score'), time());
        } catch (\Throwable $e) {
            // Fail closed without logging secrets, tokens or Google's raw response.
            $this->technicalFailure = true;
            return false;
        }
    }
}
