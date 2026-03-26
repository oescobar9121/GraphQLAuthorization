# OEscobar_GraphQLAuthorization Module

### Author
* Osvaldo Escobar Arrieta <oescobar2101@gmail.com>

### Package
OEscobar_GraphQLAuthorization

## Main Functionality
- Extends GraphQL authorization token validation for customer-related flows.

## Installation
* In production, use the `--keep-generated` option when appropriate.

### Type 1: Zip file
- Unzip the file in `app/code/OEscobar`
- Enable the module by running `php bin/magento module:enable OEscobar_GraphQLAuthorization`
- Apply database updates by running `php bin/magento setup:upgrade`
- Flush the cache by running `php bin/magento cache:flush`

### Type 2: Composer
```bash
composer require oescobar/module-graphql-authorization
```

### Copyright
Copyright © 2026 Osvaldo Escobar Arrieta
