<?php

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Cargo',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'weight', type: 'number', format: 'float')
    ]
)]
readonly class Cargo
{
    public function __construct(
        public string $name,
        public float $weight)
    {
    }
}