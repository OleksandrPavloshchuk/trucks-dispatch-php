<?php

include_once __DIR__ . "/utils.php";
$data = getJsonPostInput();

include_once __DIR__ . "/../services/DispatchService.php";
$cargo = new Cargo($data->name, floatval($data->weight));
$registration_result = (new DispatchService())->registerCargo(new CargoArrived($cargo));

include_once __DIR__ . "/../cargo-utils.php";
echo json_encode(['result' => message($registration_result)]);
