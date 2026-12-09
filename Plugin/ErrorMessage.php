<?php
/**
 * SMCstylus Google Captcha – Plugin/ErrorMessage.php.
 *
 * @author    Mihai-Călin SIMION <smcstylus@gmail.com> | https://www.smcstylus.com
 * @copyright Copyright (c) 2026 Mihai-Călin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Plugin;
class ErrorMessage
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\Config $config) {}
    public function afterGetValidationFailureMessage($subject, string $result): string { return $this->config->enabled() ? $this->config->failure() : $result; }
    public function afterGetTechnicalFailureMessage($subject, string $result): string { return $this->config->enabled() ? $this->config->technicalFailure() : $result; }
}
