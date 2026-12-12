<?php

class DispatchService
{
    public function registerTruck(TruckArrived $in): AssignmentCreated | TruckWaits {
        // TODO create full cycle
        return new TruckWaits($in->truck);
    }
}