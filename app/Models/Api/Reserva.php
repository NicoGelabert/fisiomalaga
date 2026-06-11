<?php

namespace App\Models\Api;

class Reserva extends \App\Models\Reserva
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
