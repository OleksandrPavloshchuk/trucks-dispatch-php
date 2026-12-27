# Use OpenAPI

## Install composer
```shell
sudo apt install composer
```

## Install Swagger for PHP
```shell
composer require zircote/swagger-php
```

## Append Open API description to PHP sources

```php
<?php
use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/assignments.php',
    summary: 'Get all assignments',
    responses: [
        new OA\Response(
            response: 200,
            description: 'List of assignments',
            content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(
                    ref: '#/components/schemas/Assignment'
                )
            )
        )
    ]
)]
include_once __DIR__ . '/../services/DispatchService.php';

$assignments = (new DispatchService())->getAssignments();

header('Content-Type: application/json');
echo json_encode($assignments);
```
```php
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Truck',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'capacity', type: 'number', format: 'float')
    ]
)]
```

## Generate OpenAPI

```shell
./vendor/bin/openapi \
    -b vendor/autoload.php \
    -e vendor \
    -o openapi.json \
    .
```