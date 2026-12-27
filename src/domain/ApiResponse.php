<?php

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ApiResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'result', type: 'string')
    ]
)]
readonly class ApiResponse
{
    public function __construct(
        public string $result
    )
    {
    }
}
