# content-api-common

Shared request and response models for the Flowly Content API. The API server
(`flowly-content-api`) and its PHP client (`content-api-client-php`) both use them,
so the two always agree on parameters, defaults and validation messages.

- `Flowly\Content\Request\*`: request DTOs with their query parameters, defaults,
  `toArray()` serialization and Symfony Validator constraints
- `Flowly\Content\Response\*`: plain response DTOs

The library has no runtime dependencies. Symfony Validator reads the constraints
only if you validate the requests yourself.

## Versions

| Branch | Constraints            | PHP     | symfony/validator |
|--------|------------------------|---------|-------------------|
| `2.x`  | PHP attributes         | ≥ 8.1   | 5.4, 6.4, 7.4, 8.x |
| `1.x`  | Doctrine annotations   | ≥ 7.4   | 5.4, 6.4          |

`1.x` exists for PHP 7.4 consumers (e.g. WordPress portals) and only receives fixes.

## Installation

```sh
composer require simmcomm/content-api-common:^1.12   # 1.x
```

## Validation (1.x)

```php
$validator = Validation::createValidatorBuilder()
    ->enableAnnotationMapping(true)          // Symfony 6.4: enableAttributeMapping()
    ->addDefaultDoctrineAnnotationReader()   // requires doctrine/annotations
    ->getValidator();

$violations = $validator->validate((new GetScenesRequest())->setLimit(0));
// limit: "Query parameter 'limit' must be positive."
```
