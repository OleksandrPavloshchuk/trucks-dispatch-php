<?php
include_once __DIR__ . "/../services/DispatchService.php";
$trucks = (new DispatchService())->getFreeTrucks();

echo json_encode($trucks);