# JSON Parser for PHP

[![Latest Stable Version](https://poser.pugx.org/midnite81/json-parser/version)](https://packagist.org/packages/midnite81/json-parser) [![Total Downloads](https://poser.pugx.org/midnite81/json-parser/downloads)](https://packagist.org/packages/midnite81/json-parser) [![Licence](https://poser.pugx.org/midnite81/json-parser/license.svg)](https://packagist.org/packages/midnite81/json-parser)

Encode and decode JSON with exceptions that you can catch in your application.

## Installation

The package requires the PHP JSON extension.

```bash
composer require "midnite81/json-parser:^1.0.2"
```

## Encode and decode

Import the package's `JsonException` to catch parsing errors. By default a JSON object decodes to a PHP object. Pass `true` as the second argument to receive an associative array instead.

```php
use Midnite81\JsonParser\Exceptions\JsonException;
use Midnite81\JsonParser\JsonParse;

try {
    $json = JsonParse::encode(['message' => 'Hello']);
    $object = JsonParse::decode($json);
    $array = JsonParse::decode($json, true);

    echo $object->message;
    echo $array['message'];
} catch (JsonException $exception) {
    error_log($exception->getMessage());
}
```

Use `JsonParse::decodePretty($json)` to return an indented JSON string. This helper calls PHP's JSON functions directly and does not use the package's exception handling.

## Upgrading to 1.0.2

The patch updates the test suite to PHPUnit 12. Runtime dependencies are unchanged. To run the tests from a source checkout, use PHP 8.3 or later.

```bash
composer install
vendor/bin/phpunit
```
