<?php
/**
 * SMCstylus Google Captcha – Model/Exemption.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;

class Exemption
{
    public function __construct(private Config $config,
        private \Magento\Framework\App\RequestInterface $request,
        private \Magento\Authorization\Model\UserContextInterface $userContext,
        private \Magento\Customer\Model\Session\Proxy $session,
        private \Magento\Framework\App\State $state) {}

    public function allowed(): bool
    {
        if (Policy::whitelisted((string)$this->request->getServer('REMOTE_ADDR'), $this->config->get('general/ip_whitelist'))) { return true; }
        if ($this->config->get('general/guests_only') !== '1') { return false; }
        if ($this->state->getAreaCode() === 'frontend') { return $this->session->isLoggedIn(); }
        if (str_contains((string)$this->request->getPathInfo(), '/guest-carts')) { return false; }
        return $this->userContext->getUserType() === \Magento\Authorization\Model\UserContextInterface::USER_TYPE_CUSTOMER
            && (int)$this->userContext->getUserId() > 0;
    }
}
