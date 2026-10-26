<?php
/**
 * SMCstylus Google Captcha – Controller/Checkout/Prepare.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Controller\Checkout;
class Prepare implements \Magento\Framework\App\Action\HttpPostActionInterface
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\Config $config,
        private \SMCstylus\GoogleCaptcha\Model\Verifier $verifier,
        private \SMCstylus\GoogleCaptcha\Model\CheckoutApproval $approval,
        private \Magento\Framework\App\RequestInterface $request,
        private \Magento\Framework\Controller\Result\JsonFactory $jsonFactory) {}
    public function execute()
    {
        $this->approval->clear();
        $valid = !$this->config->managed('place_order') ||
            ($this->verifier->verify($this->request->getParam('g-recaptcha-response'), 'place_order') && $this->approval->approve());
        return $this->jsonFactory->create()->setHttpResponseCode($valid ? 200 : 400)
            ->setHeader('Cache-Control', 'private, no-store, max-age=0', true)
            ->setData(['success' => $valid, 'message' => $valid ? '' : ($this->verifier->isTechnicalFailure() ? $this->config->technicalFailure() : $this->config->failure())]);
    }
}
