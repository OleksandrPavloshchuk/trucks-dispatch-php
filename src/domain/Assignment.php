<?php

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Assignment',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'truck',
            ref: '#/components/schemas/Truck'
        ),
        new OA\Property(
            property: 'cargo',
            ref: '#/components/schemas/Cargo'
        )
    ]
)]
readonly class Assignment
{
    public function __construct(
        public Truck $truck,
        public Cargo $cargo)
    {
    }
}