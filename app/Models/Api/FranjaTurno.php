<?php

namespace App\Models\Api;

class FranjaTurno extends \App\Models\FranjaTurno
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
