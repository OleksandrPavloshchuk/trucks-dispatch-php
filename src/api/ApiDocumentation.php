<?php
require_once __DIR__ . '/../domain/Truck.php';
require_once __DIR__ . '/../domain/Cargo.php';
require_once __DIR__ . '/../domain/Assignment.php';

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '0.0.0',
    title: 'Trucks Dispatch API'
)]
class ApiDocumentation
{
}

/*
class AssignmentApiDocumentation
{
    #[OA\Get(
        path: '/api/assignments',
        operationId: 'getAssignments',
        summary: 'Get all assignments',
        tags: ['Assignments'],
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
    public function getAssignments(): void
    {
    }
}
*/