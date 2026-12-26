<?php
include_once __DIR__ . "/../services/DispatchService.php";
$cargos = (new DispatchService())->getFreeCargos();

echo json_encode($cargos);