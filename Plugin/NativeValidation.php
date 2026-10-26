<?php
/**
 * SMCstylus Google Captcha – Plugin/NativeValidation.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Plugin;

class NativeValidation
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\ValidationContexts $contexts,
        private \SMCstylus\GoogleCaptcha\Model\Verifier $verifier, private \SMCstylus\GoogleCaptcha\Model\Config $config) {}
    public function aroundIsValid($subject, callable $proceed, string $token,
        \Magento\ReCaptchaValidationApi\Api\Data\ValidationConfigInterface $validation): \Magento\Framework\Validation\ValidationResult
    {
        $key = $this->contexts->get($validation);
        if ($key === null) { return $proceed($token, $validation); }
        $valid = $this->verifier->verify($token, $key);
        $code = $this->verifier->isTechnicalFailure() ? 'smc-technical-failure' : 'smc-verification-failed';
        return new \Magento\Framework\Validation\ValidationResult($valid ? [] : [$code => $this->verifier->isTechnicalFailure() ? $this->config->technicalFailure() : $this->config->failure()]);
    }
}
