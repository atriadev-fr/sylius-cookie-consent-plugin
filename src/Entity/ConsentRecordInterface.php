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

use Sylius\Resource\Model\ResourceInterface;

interface ConsentRecordInterface extends ResourceInterface
{
    public function getConsentId(): string;

    public function getPolicyVersion(): string;

    /**
     * @return list<string>
     */
    public function getCategories(): array;

    public function getCreatedAt(): \DateTimeImmutable;

    public function getChannelCode(): ?string;
}
