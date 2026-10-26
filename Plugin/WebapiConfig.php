<?php
/**
 * SMCstylus Google Captcha – Plugin/WebapiConfig.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Plugin;

use SMCstylus\GoogleCaptcha\Model\{Config, Policy};
class WebapiConfig
{
    public function __construct(private Config $config,
        private \Magento\ReCaptchaUi\Model\ValidationConfigResolverInterface $resolver,
        private \Magento\Framework\App\RequestInterface $request) {}
    public function aroundGetConfigFor($subject, callable $proceed, \Magento\ReCaptchaWebapiApi\Api\Data\EndpointInterface $endpoint)
    {
        if (!$this->config->enabled()) { return $proceed($endpoint); }
        $class = $endpoint->getServiceClass(); $method = $endpoint->getServiceMethod(); $name = $endpoint->getName();
        // Cover the direct cart-order endpoint as well as payment-information.
        if (($method === 'placeOrder' && in_array($class, ['Magento\\Quote\\Api\\CartManagementInterface', 'Magento\\Quote\\Api\\GuestCartManagementInterface'], true))
            || in_array($name, ['placeOrder','setPaymentMethodAndPlaceOrder'], true)) {
            if ($this->config->selected('place_order')) { return $this->resolver->get('place_order'); }
        }
        if ($method === 'resetPassword' || $class === 'Magento\\CustomerGraphQl\\Model\\Resolver\\ResetPassword') {
            if ($this->config->selected('customer_reset_password')) { return $this->resolver->get('customer_reset_password'); }
        }
        $native = $proceed($endpoint);
        if ($native !== null) { return $native; }
        // The native GraphQL caller asks only for mutations; catalog queries remain cacheable.
        $requestMethod = strtoupper((string)$this->request->getMethod());
        if (!in_array($requestMethod, ['POST','PUT','PATCH','DELETE'], true) && $method !== 'resolve') { return null; }
        foreach (Policy::lines($this->config->get('forms/urls')) as $pattern) {
            if (Policy::matches($this->request->getPathInfo(), $pattern)) { return $this->resolver->get('custom'); }
        }
        return null;
    }
}
