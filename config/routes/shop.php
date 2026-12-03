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

use Atriadev\SyliusCookieConsentPlugin\Controller\SaveConsentAction;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

/*
 * Outside the locale prefix of the shop: the same address serves every locale.
 */
return static function (RoutingConfigurator $routes): void {
    $routes->add('atriadev_cookie_consent_shop_save', '/cookie-consent')
        ->controller(SaveConsentAction::class)
        ->methods(['POST'])
    ;
};
