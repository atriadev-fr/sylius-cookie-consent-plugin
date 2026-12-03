<?php

/*
 * This file is part of the atriadev/sylius-cookie-consent-plugin package.
 *
 * (c) Atriadev <contact@kemp.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Atriadev\SyliusCookieConsentPlugin;

use Sylius\Bundle\CoreBundle\Application\SyliusPluginTrait;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class AtriadevSyliusCookieConsentPlugin extends Bundle
{
    use SyliusPluginTrait;

    /**
     * The plugin lives at the package root (config/, public/, templates/, translations/), not in src/.
     */
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
