<?php
/**
 * SMCstylus Google Captcha – development environment notice.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);
namespace SMCstylus\GoogleCaptcha\Block\Adminhtml;
class Environment extends \Magento\Backend\Block\Template
{
    public function __construct(\Magento\Backend\Block\Template\Context $context,
        private \Magento\Framework\App\State $state, array $data = []) { parent::__construct($context, $data); }
    public function visible(): bool
    {
        if ($this->getRequest()->getParam('section') !== 'smc_google_captcha') { return false; }
        $storeId = $this->getRequest()->getParam('store');
        $websiteId = $this->getRequest()->getParam('website');
        $store = $storeId ? $this->_storeManager->getStore($storeId)
            : ($websiteId ? $this->_storeManager->getWebsite($websiteId)->getDefaultStore() : $this->_storeManager->getDefaultStoreView());
        $host = $store ? (string)parse_url($store->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB, true), PHP_URL_HOST) : '';
        return $this->state->getMode() !== \Magento\Framework\App\State::MODE_PRODUCTION
            || \SMCstylus\GoogleCaptcha\Model\Policy::localHostname($host);
    }
}
