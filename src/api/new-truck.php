<?php


$json = file_get_contents('php://input');
$data = json_decode($json);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

include_once __DIR__ . "/../services/DispatchService.php";

$truck = new Truck($data->name, floatval($data->capacity));
$truckArrived = new TruckArrived($truck);
$registration_result = (new DispatchService())->registerTruck($truckArrived);

include_once __DIR__ . "/../truck-utils.php";

echo json_encode(['result' => message($registration_result)]);