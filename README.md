## Requirements
Docker Compose is required to run/start the project

All make commands must be executed in the terminal from the project's root directory

## Installation
- `make init`

## Tests
- `make run-tests`

## Code quality
1) create `.php-cs-fixer.php` file and set configs from `.php-cs-fixer.php.dist` file
2) create `phpstan.neon` file and set configs from `phpstan.neon.dist` file

* to check: `make code-quality-checks (phpstan & csfixer)`
* to fix cs errors: - `make cs-fix`

## How to add new provider
if you need new provider:
1) `Сheck services.yaml in config directory`
2) `Search 'App\PaymentProvider\PaymentProviderResolver'`
3) `Add new call with Provider name (from url)`
4) `Add new interface implementation (App\PaymentProvider\PaymentProviderInterface)`
