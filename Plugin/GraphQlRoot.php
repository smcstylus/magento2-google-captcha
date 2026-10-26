<?php
/**
 * SMCstylus Google Captcha – validate GraphQL mutations once at their root.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);
namespace SMCstylus\GoogleCaptcha\Plugin;
class GraphQlRoot
{
    public function __construct(private \SMCstylus\GoogleCaptcha\Model\Config $config) {}
    public function aroundBeforeResolve($subject, callable $proceed, $resolver, $field, $context,
        \Magento\Framework\GraphQl\Schema\Type\ResolveInfo $info): void
    {
        // Nested response resolvers must not consume the mutation's single-use token again.
        if ($this->config->enabled() && $info->parentType->name !== 'Mutation') { return; }
        $proceed($resolver, $field, $context, $info);
    }
}
