<?php
/**
 * SMCstylus Google Captcha – Model/Config.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class Config
{
    public function __construct(private ScopeConfigInterface $scopeConfig, private EncryptorInterface $encryptor, private StoreManagerInterface $stores) {}
    public function get(string $path): string { return (string)$this->scopeConfig->getValue('smc_google_captcha/' . $path, ScopeInterface::SCOPE_STORE); }
    public function enabled(): bool { return $this->get('general/enabled') === '1'; }
    public function selected(string $key): bool { return in_array($key, explode(',', $this->get('forms/selected')), true); }
    public function managed(string $key): bool { return $this->enabled() && ($this->selected($key) || $key === 'custom'); }
    public function type(): string { return $this->get('setup/type'); }
    private function keyGroup(): string { return Policy::localHostname($this->hostname()) ? 'development/' : 'setup/'; }
    public function siteKey(): string { return trim($this->get($this->keyGroup() . ($this->type() === 'recaptcha_v3' ? 'site_key_v3' : 'site_key_v2'))); }
    public function secret(): string { return $this->encryptor->decrypt($this->get($this->keyGroup() . ($this->type() === 'recaptcha_v3' ? 'secret_key_v3' : 'secret_key_v2'))); }
    public function hostname(): string { return (string)parse_url($this->stores->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB, true), PHP_URL_HOST); }
    public function localFailure(): string { return (string)__('reCAPTCHA verification failed on localhost. Check that this hostname is authorized in Google reCAPTCHA or configure a dedicated development key, then try again.'); }
    public function failure(): string { if (Policy::localHostname($this->hostname())) { return $this->localFailure(); } return (string)__($this->get('setup/error_message') ?: 'Verification failed. Please try again.'); }
    public function technicalFailure(): string { if (Policy::localHostname($this->hostname())) { return $this->localFailure(); } return (string)__($this->get('setup/technical_message') ?: 'Verification is temporarily unavailable. Please try again.'); }
    public function action(string $key): string { return 'smc_' . $key; }
    public function ui(string $key): array
    {
        return ['smc' => true, 'key' => $key, 'type' => $this->type(), 'errorMessage' => $this->failure(), 'technicalMessage' => $this->technicalFailure(),
            'configured' => $this->siteKey() !== '' && $this->secret() !== '',
            'localMessage' => Policy::localHostname($this->hostname()) ? (string)__('Local development: Google reCAPTCHA requires a key authorized for this hostname.') : '',
            'eligibilityUrl' => $this->stores->getStore()->getUrl('smcgooglecaptcha/eligibility/index', ['_secure' => true]),
            'hasExemptions' => $this->get('general/guests_only') === '1' || trim($this->get('general/ip_whitelist')) !== '',
            'rendering' => ['sitekey' => $this->siteKey(), 'size' => $this->type() === 'recaptcha' ? ($this->get('setup/size') === 'compact' ? 'compact' : 'normal') : 'invisible',
                'badge' => $this->get('setup/badge'), 'theme' => $this->get('setup/theme'), 'hl' => $this->get('setup/language'),
                'action' => $this->action($key)], 'invisible' => $this->type() !== 'recaptcha'];
    }
}
