<?php
/**
 * Copyright © 2026 Osvaldo Escobar Arrieta
 *
 * @authors
 * @author Osvaldo Escobar Arrieta <oescobar2101@gmail.com>
 * @author Osvaldo Escobar Arrieta <oescobar2101@gmail.com>
 * @date        08/01/2024, 6:00 PM
 * @category    OEscobar
 * @module      OEscobar/GraphQLAuthorization
 */

declare(strict_types = 1);

namespace OEscobar\GraphQLAuthorization\Model\Data;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    protected const XML_TOKEN_ENABLE = 'graphql_authorization/general/enable';
    protected const XML_TOKEN_AUTHORIZATION = 'graphql_authorization/general/token';
    protected const XML_TOKEN_EXPIRATION_TIME = 'graphql_authorization/general/token_expiration_time';

    /**
     * @param StoreManagerInterface $storeManager
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        protected StoreManagerInterface $storeManager,
        protected ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Get config value
     *
     * @param string $configPath
     *
     * @return string|null
     * @throws NoSuchEntityException
     */
    public function getConfigValue(string $configPath): ?string
    {
        $storeId = $this->storeManager->getStore()->getId();
        return $this->scopeConfig->getValue($configPath, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Check if config flag is set
     *
     * @param string $configPath
     * @return bool
     * @throws NoSuchEntityException
     */
    public function hasConfigFlag(string $configPath): bool
    {
        $storeId = $this->storeManager->getStore()->getId();
        return $this->scopeConfig->isSetFlag($configPath, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return bool
     * @throws NoSuchEntityException
     */
    public function getIsEnabledAuthorizationToken(): bool
    {
        return $this->hasConfigFlag(self::XML_TOKEN_ENABLE);
    }

    /**
     * @return string|null
     * @throws NoSuchEntityException
     */
    public function getAuthorizationToken(): ?string
    {
        return $this->getConfigValue(self::XML_TOKEN_AUTHORIZATION);
    }

    /**
     * @return string|null
     * @throws NoSuchEntityException
     */
    public function getTokenExpirationTime(): ?string
    {
        return $this->getConfigValue(self::XML_TOKEN_EXPIRATION_TIME);
    }
}
