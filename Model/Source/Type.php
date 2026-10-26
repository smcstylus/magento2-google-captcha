<?php
/**
 * SMCstylus Google Captcha – Model/Source/Type.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model\Source;
class Type implements \Magento\Framework\Data\OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [['value' => 'recaptcha', 'label' => __('reCAPTCHA v2 Checkbox')], ['value' => 'invisible', 'label' => __('reCAPTCHA v2 Invisible')], ['value' => 'recaptcha_v3', 'label' => __('reCAPTCHA v3')]];
    }
}
