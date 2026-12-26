<?php
include_once __DIR__ . "/../services/DispatchService.php";
$assignments = (new DispatchService())->getAssignments();

echo json_encode($assignments);