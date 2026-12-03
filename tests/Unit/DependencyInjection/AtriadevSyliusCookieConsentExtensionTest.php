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

namespace Tests\Atriadev\SyliusCookieConsentPlugin\Unit\DependencyInjection;

use Atriadev\SyliusCookieConsentPlugin\Channel\SyliusChannelCodeProvider;
use Atriadev\SyliusCookieConsentPlugin\DependencyInjection\AtriadevSyliusCookieConsentExtension;
use Atriadev\SyliusCookieConsentPlugin\Entity\ConsentRecord;
use Atriadev\SyliusCookieConsentPlugin\Menu\AdminMenuListener;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\CoreBundle\SyliusCoreBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;

#[CoversClass(AtriadevSyliusCookieConsentExtension::class)]
final class AtriadevSyliusCookieConsentExtensionTest extends TestCase
{
    private const TEMPLATES = [
        'atriadev_cookie_consent_stylesheets' => '@FlorentinGarnierCookieConsent/stylesheets.html.twig',
        'atriadev_cookie_consent_banner' => '@FlorentinGarnierCookieConsent/banner.html.twig',
        'atriadev_cookie_consent_javascripts' => '@FlorentinGarnierCookieConsent/javascripts.html.twig',
    ];

    public function testItLoadsTheServicesOfTheShop(): void
    {
        $container = new ContainerBuilder();

        (new AtriadevSyliusCookieConsentExtension())->load([], $container);

        self::assertTrue($container->hasDefinition(SyliusChannelCodeProvider::class));
        self::assertTrue($container->hasDefinition(AdminMenuListener::class));
    }

    public function testTheBundleStoresTheRecordsAsAResourceWithTheChannel(): void
    {
        self::assertSame(
            [['records' => ['class' => ConsentRecord::class], 'channel_code_provider' => SyliusChannelCodeProvider::class]],
            self::prepended('florentin_garnier_cookie_consent'),
        );
    }

    public function testItRegistersTheConsentRecordsAsAResourceWithItsMappingAndMigrations(): void
    {
        $container = new ContainerBuilder();

        (new AtriadevSyliusCookieConsentExtension())->prepend($container);

        self::assertIsArray(self::get($container->getExtensionConfig('sylius_resource'), 0, 'resources', 'atriadev_cookie_consent.consent_record'));
        self::assertIsArray(self::get($container->getExtensionConfig('sylius_grid'), 0, 'grids', 'atriadev_cookie_consent_admin_consent_record'));
        self::assertDirectoryExists(self::stringAt($container->getExtensionConfig('doctrine'), 0, 'orm', 'mappings', 'AtriadevSyliusCookieConsentPlugin', 'dir'));
        self::assertDirectoryExists(self::stringAt($container->getExtensionConfig('doctrine_migrations'), 0, 'migrations_paths', 'Atriadev\SyliusCookieConsentPlugin\Migrations'));
    }

    public function testItRendersTheBannerInTheLayoutTemplateEventsOfTheShop(): void
    {
        if ('1' !== SyliusCoreBundle::MAJOR_VERSION) {
            self::markTestSkipped('Sylius 1 only.');
        }

        $config = self::prepended('sylius_ui');

        foreach (['sylius.shop.layout.stylesheets', 'sylius.shop.layout.before_body', 'sylius.shop.layout.javascripts'] as $index => $event) {
            $block = array_keys(self::TEMPLATES)[$index];
            self::assertSame(self::TEMPLATES[$block], self::get($config, 0, 'events', $event, 'blocks', $block, 'template'), $event);
        }
    }

    public function testItRendersTheBannerInTheLayoutHooksOfTheShop(): void
    {
        if ('1' === SyliusCoreBundle::MAJOR_VERSION) {
            self::markTestSkipped('Sylius 2 only.');
        }

        $config = self::prepended('sylius_twig_hooks');

        foreach (['sylius_shop.base#stylesheets', 'sylius_shop.base.header', 'sylius_shop.base#javascripts'] as $index => $hook) {
            $block = array_keys(self::TEMPLATES)[$index];
            self::assertSame(self::TEMPLATES[$block], self::get($config, 0, 'hooks', $hook, $block, 'template'), $hook);
        }
    }

    /**
     * @return array<mixed> the configurations prepended for the extension, typed differently across Symfony versions
     */
    private static function prepended(string $extension): array
    {
        $container = new ContainerBuilder();

        (new AtriadevSyliusCookieConsentExtension())->prepend($container);

        return $container->getExtensionConfig($extension);
    }

    private static function stringAt(mixed $config, int|string ...$path): string
    {
        $value = self::get($config, ...$path);
        self::assertIsString($value);

        return $value;
    }

    private static function get(mixed $config, int|string ...$path): mixed
    {
        foreach ($path as $key) {
            self::assertIsArray($config);
            self::assertArrayHasKey($key, $config);
            $config = $config[$key];
        }

        return $config;
    }
}
