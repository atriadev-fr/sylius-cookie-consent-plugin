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

namespace Atriadev\SyliusCookieConsentPlugin\Entity;

use FlorentinGarnier\CookieConsent\ConsentRecord as BaseConsentRecord;
use Sylius\Resource\Model\ResourceInterface;

/**
 * The record of the bundle, as a Sylius resource listed in the admin, in the atriadev_cookie_consent_record table.
 */
class ConsentRecord extends BaseConsentRecord implements ResourceInterface
{
}
