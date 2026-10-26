<?php
/**
 * SMCstylus Google Captcha – Controller/Eligibility/Index.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Controller\Eligibility;
class Index implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\Exemption $exemption,
        private \Magento\Framework\Controller\Result\JsonFactory $jsonFactory) {}
    public function execute()
    {
        return $this->jsonFactory->create()->setHeader('Cache-Control', 'private, no-store, max-age=0', true)
            ->setData(['exempt' => $this->exemption->allowed()]);
    }
}
