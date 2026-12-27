<?php

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Truck',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'capacity', type: 'number', format: 'float')
    ]
)]
readonly class Truck
{
    public function __construct(
        public string $name,
        public float $capacity)
    {
    }
}