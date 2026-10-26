<?php
/**
 * SMCstylus Google Captcha – Model/CheckoutApproval.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;
class CheckoutApproval
{
    public function __construct(private \Magento\Checkout\Model\Session $session) {}
    public function clear(): void { $this->session->unsetData('smc_google_captcha_approval'); }
    public function approve(): bool
    {
        $id = (int)$this->session->getQuoteId();
        if (!$id || !$this->session->getQuote()->getIsActive()) { return false; }
        $this->session->setData('smc_google_captcha_approval', ['quote' => $id, 'expires' => time() + 110]);
        return true;
    }
    public function consume(): bool
    {
        $grant = $this->session->getData('smc_google_captcha_approval');
        $this->clear();
        return is_array($grant) && ($grant['quote'] ?? 0) === (int)$this->session->getQuoteId()
            && ($grant['quote'] ?? 0) > 0 && ($grant['expires'] ?? 0) >= time();
    }
}
