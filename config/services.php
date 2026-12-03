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

use Atriadev\SyliusCookieConsentPlugin\Command\PurgeConsentRecordsCommand;
use Atriadev\SyliusCookieConsentPlugin\Consent\ConsentCookie;
use Atriadev\SyliusCookieConsentPlugin\Consent\ConsentPolicy;
use Atriadev\SyliusCookieConsentPlugin\Controller\SaveConsentAction;
use Atriadev\SyliusCookieConsentPlugin\Menu\AdminMenuListener;
use Atriadev\SyliusCookieConsentPlugin\Twig\CookieConsentExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\param;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(ConsentPolicy::class)
        ->factory([ConsentPolicy::class, 'fromConfiguration'])
        ->args([param('atriadev_cookie_consent.policy_version'), param('atriadev_cookie_consent.categories')])
    ;

    $services->set(ConsentCookie::class)->args([
        service(ConsentPolicy::class),
        param('atriadev_cookie_consent.cookie.name'),
        param('atriadev_cookie_consent.cookie.lifetime'),
        param('atriadev_cookie_consent.cookie.domain'),
    ]);

    $services->set(SaveConsentAction::class)
        ->args([
            service(ConsentPolicy::class),
            service(ConsentCookie::class),
            service('atriadev_cookie_consent.manager.consent_record'),
            service('sylius.context.channel'),
        ])
        ->tag('controller.service_arguments')
        ->public()
    ;

    $services->set(CookieConsentExtension::class)
        ->args([
            service(ConsentPolicy::class),
            service(ConsentCookie::class),
            service('request_stack'),
            service('router'),
            param('atriadev_cookie_consent.privacy_policy.route'),
            param('atriadev_cookie_consent.privacy_policy.parameters'),
            param('atriadev_cookie_consent.google_consent_mode.signals'),
        ])
        ->tag('twig.extension')
    ;

    $services->set(PurgeConsentRecordsCommand::class)
        ->args([service('atriadev_cookie_consent.repository.consent_record'), param('atriadev_cookie_consent.records.retention')])
        ->tag('console.command')
    ;

    $services->set(AdminMenuListener::class)->tag('kernel.event_listener', ['event' => 'sylius.menu.admin.main']);
};
