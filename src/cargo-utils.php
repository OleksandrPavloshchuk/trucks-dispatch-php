<?php

function cargoWaitsMessage(Cargo $cargo): string
{
    $name = $cargo->name;
    $weight = $cargo->weight;
    return "Вантаж \"$name\" вагою $weight очікує призначення.";
}

function assignmentCreatedMessage(Assignment $assignment): string
{
    $truck_name = $assignment->truck->name;
    $capacity = $assignment->truck->capacity;
    $cargo_name = $assignment->cargo->name;
    $weight = $assignment->cargo->weight;

    return "Вантаж \"$cargo_name\" вагою $weight призначено на вантажівку \"$truck_name\" вантажопідоймністю $capacity.";
}

function message(AssignmentCreated|CargoWaits $registration_result): string
{
    return ($registration_result instanceof CargoWaits)
        ? cargoWaitsMessage($registration_result->cargo)
        : assignmentCreatedMessage($registration_result->assignment);
}
