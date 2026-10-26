<?php
/**
 * SMCstylus Google Captcha – Block/CustomForms.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Block;
class CustomForms extends \Magento\Framework\View\Element\Template
{
    public function __construct(\Magento\Framework\View\Element\Template\Context $context,
        private \SMCstylus\GoogleCaptcha\Model\Config $config, array $data = []) { parent::__construct($context, $data); }
    public function settings(): array
    {
        if (!$this->config->enabled()) { return []; }
        $standard = [];
        foreach (\SMCstylus\GoogleCaptcha\Model\Policy::ROUTES as $route => $key) {
            if ($this->config->selected($key)) { $standard[$route] = $key; }
        }
        return ['ui' => $this->config->ui('custom'),
            'standard' => $standard,
            'blog' => $this->config->selected('blog_comments') ? $this->config->ui('blog_comments') : null,
            'checkout' => $this->config->managed('place_order') ? $this->config->ui('place_order') : null,
            'prepareUrl' => $this->getUrl('smcgooglecaptcha/checkout/prepare', ['_secure' => true]),
            'selectors' => \SMCstylus\GoogleCaptcha\Model\Policy::lines($this->config->get('forms/selectors')),
            'urls' => \SMCstylus\GoogleCaptcha\Model\Policy::lines($this->config->get('forms/urls')),
            'reset' => $this->config->selected('customer_reset_password') ? $this->config->ui('customer_reset_password') : null];
    }
}
