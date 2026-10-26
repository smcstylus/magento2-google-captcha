<?php
/**
 * SMCstylus Google Captcha – Plugin/NativeConfig.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Plugin;

use SMCstylus\GoogleCaptcha\Model\Config;
use SMCstylus\GoogleCaptcha\Model\ValidationContexts;

class NativeConfig
{
    public function __construct(private Config $config, private ValidationContexts $contexts,
        private \SMCstylus\GoogleCaptcha\Model\Exemption $exemption,
        private \Magento\Framework\App\RequestInterface $request,
        private \Magento\ReCaptchaValidationApi\Api\Data\ValidationConfigInterfaceFactory $factory) {}
    public function aroundResolve($subject, callable $proceed, \Magento\Framework\App\RequestInterface $request): string
    {
        if (!$this->config->enabled()) { return $proceed($request); }
        if ($subject instanceof \Magento\ReCaptchaCustomer\Model\AjaxLogin\CaptchaResponseResolver) {
            $body = json_decode((string)$request->getContent(), true);
            $token = is_array($body) ? ($body['g-recaptcha-response'] ?? null) : null;
        } else {
            $token = $request->getParam('g-recaptcha-response');
        }
        return is_string($token) && strlen($token) <= 8192 ? $token : '';
    }
    public function aroundGetCaptchaTypeFor($subject, callable $proceed, string $key): ?string
    { return $this->config->managed($key) ? $this->config->type() : $proceed($key); }
    public function aroundIsCaptchaEnabledFor($subject, callable $proceed, string $key): bool
    {
        if (!$this->config->managed($key)) { return $proceed($key); }
        // Eligibility is private; never vary full-page cached HTML by the visitor IP.
        return strtoupper((string)$this->request->getMethod()) === 'GET' || !$this->exemption->allowed();
    }
    public function aroundGet($subject, callable $proceed, string $key)
    {
        if (!$this->config->managed($key)) { return $proceed($key); }
        if ($subject instanceof \Magento\ReCaptchaUi\Model\UiConfigResolver) { return $this->config->ui($key); }
        $config = $this->factory->create(['privateKey' => '', 'remoteIp' => '', 'validationFailureMessage' => $this->config->failure()]);
        $this->contexts->set($config, $key);
        return $config;
    }
}
