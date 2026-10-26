<?php
/**
 * SMCstylus Google Captcha – Model/Backend/Validated.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model\Backend;

class Validated extends \Magento\Framework\App\Config\Value
{
    public function beforeSave()
    {
        $field = basename((string)$this->getPath());
        $value = $this->getValue();
        if ($field === 'selected') {
            if (is_string($value)) { $value = explode(',', $value); }
            if (!is_array($value) || array_diff($value, array_keys(\SMCstylus\GoogleCaptcha\Model\Policy::FORMS))) { throw new \Magento\Framework\Exception\LocalizedException(__('Invalid protected form.')); }
        } elseif (!is_scalar($value) && $value !== null) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Invalid configuration value.'));
        } elseif ($field === 'score' && (!is_numeric($value) || (float)$value < 0 || (float)$value > 1)) {
            throw new \Magento\Framework\Exception\LocalizedException(__('The score must be between 0 and 1.'));
        } elseif ($field === 'ip_whitelist') {
            foreach (\SMCstylus\GoogleCaptcha\Model\Policy::lines((string)$value) as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP)) { throw new \Magento\Framework\Exception\LocalizedException(__('Enter one valid IPv4 or IPv6 address per line.')); }
            }
        } elseif ($field === 'urls') {
            foreach (\SMCstylus\GoogleCaptcha\Model\Policy::lines((string)$value) as $url) {
                if (!preg_match('~^/?[a-zA-Z0-9][a-zA-Z0-9_/*.-]*$~D', $url) || strlen($url) > 512 || str_contains($url, '..')) {
                    throw new \Magento\Framework\Exception\LocalizedException(__('Use relative request paths, optionally with a wildcard.'));
                }
            }
        } elseif ($field === 'language' && $value !== '' && !preg_match('/^[a-z]{2,3}(?:-[A-Za-z]{2,8})?$/D', (string)$value)) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Enter a Google language code or leave empty.'));
        } elseif (isset(['enabled'=>1,'guests_only'=>1][$field]) && !in_array((string)$value, ['0','1'], true)) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Invalid configuration value.'));
        } elseif (isset(['type'=>1,'theme'=>1,'badge'=>1,'size'=>1][$field])) {
            $allowed = ['type'=>['recaptcha','invisible','recaptcha_v3'],'theme'=>['light','dark'],'badge'=>['bottomright','bottomleft','inline'],'size'=>['normal','compact']];
            if (!in_array($value, $allowed[$field], true)) { throw new \Magento\Framework\Exception\LocalizedException(__('Invalid configuration value.')); }
        }
        if (is_string($value) && strlen($value) > 16384) { throw new \Magento\Framework\Exception\LocalizedException(__('Configuration value is too long.')); }
        return parent::beforeSave();
    }
}
