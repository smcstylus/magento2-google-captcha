<?php
/**
 * SMCstylus Google Captcha – Model/Source/Forms.php.
 *
 * @author    Mihai-Călin SIMION <smcstylus@gmail.com> | https://www.smcstylus.com
 * @copyright Copyright (c) 2026 Mihai-Călin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model\Source;
class Forms implements \Magento\Framework\Data\OptionSourceInterface
{
    public function toOptionArray(): array
    {
        $options = [];
        foreach (\SMCstylus\GoogleCaptcha\Model\Policy::FORMS as $value => $label) { $options[] = ['value' => $value, 'label' => __($label)]; }
        return $options;
    }
}
