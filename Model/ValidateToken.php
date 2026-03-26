<?php
/**
 * Copyright © 2026 Osvaldo Escobar Arrieta
 *
 * @author Osvaldo Escobar Arrieta <oescobar2101@gmail.com>
 * @author Osvaldo Escobar Arrieta <oescobar2101@gmail.com>
 * @date        08/01/2024, 6:00 PM
 * @category    OEscobar
 * @module      OEscobar/GraphQLAuthorization
 */

declare(strict_types=1);

namespace OEscobar\GraphQLAuthorization\Model;

use DateTime;
use DateTimeZone;
use Magento\Framework\Exception\NoSuchEntityException;
use OEscobar\GraphQLAuthorization\Model\Data\Config;
use Magento\Framework\Encryption\EncryptorInterface;

/**
 * This class model app validate token
 *
 * @class ValidateToken
 * @since 8/1/2024
 * @version 1.0.0
 */
class ValidateToken
{
    protected const CONFIG_TIMEZONE = 'UTC';

    /**
     * @param Config $config
     * @param EncryptorInterface $encryptor
     */
    public function __construct(
        protected Config $config,
        protected EncryptorInterface $encryptor
    ) {
    }

    /**
     * @param string|int|bool $token
     * @param mixed $space
     * @return bool
     * @throws NoSuchEntityException
     */
    public function validateAuthorizationToken(mixed $token, mixed $space): bool
    {
        /**
         * Module is inactive
         */
        $isEnable = $this->config->getIsEnabledAuthorizationToken();
        if (!$isEnable) {
            return true;
        }

        $configToken = $this->configEncryptedToken($space);
        $expirationTime = $this->configTokenExpirationTime($space);

        if ($token === $configToken && $expirationTime) {
            return true;
        }else{
            return false;
        }
    }

    /**
     * Generate sha256 token to purchase with mobile app
     *
     * @param string|int $space
     * @return string The token
     * @throws NoSuchEntityException
     */
    private function configEncryptedToken(mixed $space): string
    {
        $configToken = $this->encryptor->decrypt($this->config->getAuthorizationToken());
        $hashDate = $space . $configToken . $space;

        return hash('sha256', $hashDate);
    }

    /**
     * Valid token expiration time app vs magento
     *
     * @param string|int $space
     * @return bool return true o false
     * @throws NoSuchEntityException
     */
    private function configTokenExpirationTime(mixed $space): bool
    {
        $unixTimestamp = $this->getUnixTimestamp();
        $tokenExpirationTime = (int) $this->config->getTokenExpirationTime();

        return abs($unixTimestamp - (int) $space) <= $tokenExpirationTime;
    }

    /**
     * Convert a UNIX timestamp to a date string in UTC-8 timezone.
     * @return int The formatted unix
     */
    private function getUnixTimestamp(): int
    {
        $currentTimestamp = new DateTime();
        $currentTimestamp->setTimezone(new DateTimeZone(self::CONFIG_TIMEZONE));
        $currentTimestamp->format('Y-m-d H:i:s.u');

        // Get the Unix timestamp from the DateTime object.
        return (int) $currentTimestamp->getTimestamp();
    }
}
