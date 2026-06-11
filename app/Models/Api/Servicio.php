<?php

namespace App\Models\Api;

class Servicio extends \App\Models\Servicio
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
