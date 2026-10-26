<?php
/**
 * SMCstylus Google Captcha – Plugin/HyvaCheckout.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Plugin;
class HyvaCheckout
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\Config $config,
        private \SMCstylus\GoogleCaptcha\Model\CheckoutApproval $approval,
        private \SMCstylus\GoogleCaptcha\Model\Exemption $exemption) {}
    public function beforePlaceOrder($subject, ...$args): array
    {
        if ($this->config->managed('place_order') && !$this->exemption->allowed() && !$this->approval->consume()) {
            throw new \Magento\Framework\Exception\LocalizedException(__($this->config->failure()));
        }
        return $args;
    }
}
