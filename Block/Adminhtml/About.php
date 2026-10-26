<?php
/**
 * SMCstylus Google Captcha – Block/Adminhtml/About.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Block\Adminhtml;
class About extends \SMCstylus\MainCore\Block\Adminhtml\AbstractAbout
{
    public function getCatalogueEntry(): array
    {
        $entry = parent::getCatalogueEntry();
        if ($entry) { return $entry; }
        // Local installations also need accurate metadata before remote publication.
        $meta = $this->moduleMeta->getComposerMeta($this->getModuleSystemName());
        $repo = (string)($meta['url'] ?? '');
        return $meta + ['urls' => ['repository' => $repo, 'docs' => $repo . '#readme',
            'changelog' => $repo . '/blob/main/CHANGELOG.md']];
    }
    public function getModuleSystemName(): string { return 'SMCstylus_GoogleCaptcha'; }
    public function getIconClass(): string { return 'ri-robot-2-line'; }
    public function getConfigUrl(): ?string { return $this->getUrl('adminhtml/system_config/edit', ['section'=>'smc_google_captcha']); }
    public function getHelpUrl(): ?string { return $this->getUrl('smcgooglecaptcha/help/index'); }
    public function getSummary(): string { return (string)__('Google reCAPTCHA protection for Magento forms, checkout and custom endpoints.'); }
    public function getCapabilityGroups(): array
    {
        return [['label'=>(string)__('Google Captcha'), 'items'=>[
            ['icon'=>'ri-robot-2-line','title'=>(string)__('Server verification'),'text'=>(string)__('Checks success, errors, hostname, token age and v3 action and score. Google outages and quota errors fail closed.')],
            ['icon'=>'ri-checkbox-circle-line','title'=>(string)__('Three CAPTCHA types'),'text'=>(string)__('v2 Checkbox, v2 Invisible and v3, with language, theme and badge position controls.')],
            ['icon'=>'ri-shopping-cart-line','title'=>(string)__('Forms and checkout'),'text'=>(string)__('Native Magento validation for customer forms, newsletter, contact, reviews and order placement, plus custom routes and selectors.')],
            ['icon'=>'ri-user-settings-line','title'=>(string)__('Scoped configuration'),'text'=>(string)__('Store View settings, guests-only protection and exact IPv4/IPv6 exemptions without private data in page cache.')]
        ]]];
    }
}
