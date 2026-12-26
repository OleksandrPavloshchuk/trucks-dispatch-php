<?php

function truckWaitsMessage(Truck $truck): string
{
    $name = $truck->name;
    $capacity = $truck->capacity;
    return "Вантажівка \"$name\" вантажопідоймністю $capacity очікує призначення.";
}

function assignmentCreatedMessage(Assignment $assignment): string
{
    $truck_name = $assignment->truck->name;
    $capacity = $assignment->truck->capacity;
    $cargo_name = $assignment->cargo->name;
    $weight = $assignment->cargo->weight;

    return "Вантаж \"$cargo_name\" вагою $weight призначено на вантажівку \"$truck_name\" вантажопідоймністю $capacity.";
}

function message(AssignmentCreated|TruckWaits $registration_result): string
{
    return ($registration_result instanceof TruckWaits)
        ? truckWaitsMessage($registration_result->truck)
        : assignmentCreatedMessage($registration_result->assignment);
}


