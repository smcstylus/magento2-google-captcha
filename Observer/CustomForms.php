<?php
/**
 * SMCstylus Google Captcha – Observer/CustomForms.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Observer;

use SMCstylus\GoogleCaptcha\Model\{Config, Policy, Verifier};
class CustomForms implements \Magento\Framework\Event\ObserverInterface
{
    public function __construct(private Config $config, private Verifier $verifier,
        private \Magento\Framework\App\ActionFlag $flag, private \Magento\Framework\Message\ManagerInterface $messages,
        private \Magento\Framework\UrlInterface $url,
        private \Magento\Framework\App\RequestInterface $request,
        private \Magento\Framework\App\ResponseInterface $response) {}
    public function execute(\Magento\Framework\Event\Observer $observer): void
    {
        $request = $this->request;
        if (!$this->config->enabled()) { return; }
        $route = strtolower($request->getRouteName() . '/' . $request->getControllerName() . '/' . $request->getActionName());
        $blog = $route === 'smcstylus_blog/post/view' && $request->getParam('cmt_text') !== null
            && $this->config->selected('blog_comments');
        if (!$blog && !$request->isPost()) { return; }
        $key = null;
        if ($blog) { $key = 'blog_comments'; }
        elseif ($route === 'customer/account/resetpasswordpost' && $this->config->selected('customer_reset_password')) { $key = 'customer_reset_password'; }
        elseif (isset(Policy::ROUTES[$route]) && $this->config->selected(Policy::ROUTES[$route])) { return; }
        else {
            foreach (Policy::lines($this->config->get('forms/urls')) as $pattern) {
                if (Policy::matches($request->getPathInfo(), $pattern) || Policy::matches($route, $pattern)) { $key = 'custom'; break; }
            }
        }
        if ($key === null || (($request->isPost() || !$blog) && $this->verifier->verify($request->getPost('g-recaptcha-response') ?: $request->getHeader('X-ReCaptcha'), $key))) { return; }
        $message = $this->verifier->isTechnicalFailure() ? $this->config->technicalFailure() : $this->config->failure();
        $this->flag->set('', \Magento\Framework\App\Action\Action::FLAG_NO_DISPATCH, true);
        if ($blog) {
            // The blog renders application errors from a successful JSON response.
            $this->response->setHttpResponseCode(200)->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode(['status' => 'error', 'error' => $message]));
        } elseif ($request->isAjax()) {
            $this->response->setHttpResponseCode(400)->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode(['errors' => true, 'message' => $message]));
        } else {
            $this->messages->addErrorMessage($message);
            $target = $key === 'customer_reset_password' ? 'customer/account/createpassword' : '';
            $this->response->setRedirect($this->url->getUrl($target));
        }
    }
}
