<?php
/**
 * SMCstylus Google Captcha – Model/ValidationContexts.php.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
declare(strict_types=1);

namespace SMCstylus\GoogleCaptcha\Model;

class ValidationContexts
{
    private \WeakMap $keys;
    public function __construct() { $this->keys = new \WeakMap(); }
    public function set(object $config, string $key): void { $this->keys[$config] = $key; }
    public function get(object $config): ?string { return $this->keys[$config] ?? null; }
}
