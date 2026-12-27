<?php
require_once __DIR__ . '/../domain/Truck.php';
require_once __DIR__ . '/../domain/Cargo.php';
require_once __DIR__ . '/../domain/Assignment.php';
require_once __DIR__ . '/../domain/ApiResponse.php';

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '0.0.0',
    title: 'API для застосунку розподілу вантажівок'
)]
class ApiDocumentation
{
}

class GetAssignmentsApiDocumentation
{
    #[OA\Get(
        path: '/api/assignments',
        operationId: 'getAssignments',
        summary: 'Отримати список всіх замовлень',
        tags: ['Assignments'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список всіх замовлень',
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

class GetFreeTrucksApiDocumentation
{
    #[OA\Get(
        path: '/api/free-trucks',
        operationId: 'getFreeTrucks',
        summary: 'Отримати список вантажівок, для яких нема вантажів',
        tags: ['Trucks'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список вантажівок, для яких нема вантажів',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Truck'
                    )
                )
            )
        ]
    )]
    public function getFreeTrucks(): void
    {
    }
}

class GetFreeCargosApiDocumentation
{
    #[OA\Get(
        path: '/api/free-cargos',
        operationId: 'getFreeCargos',
        summary: 'Отримати список вантажів, для яких нема вантажівок',
        tags: ['Cargos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список вантажів, для яких нема вантажівок',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Cargo'
                    )
                )
            )
        ]
    )]
    public function getFreeCargos(): void
    {
    }
}

class PostAddTruckApiDocumentation
{
    #[OA\Post(
        path: '/api/add-truck',
        operationId: 'addTruck',
        summary: 'Добавити нову вантажівку',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/Truck'
            )
        ),
        tags: ['Trucks'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Результат додавання вантажівки',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ApiResponse'
                )
            )
        ]
    )]
    public function addTruck(): void
    {
    }
}

class PostAddCargoApiDocumentation
{
    #[OA\Post(
        path: '/api/add-cargo',
        operationId: 'addCargo',
        summary: 'Добавити новий вантаж',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/Cargo'
            )
        ),
        tags: ['Cargos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Результат додавання вантажу',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ApiResponse'
                )
            )
        ]
    )]
    public function addCargo(): void
    {
    }
}
