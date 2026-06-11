<?php

namespace App\Models\Api;

class Certificacion extends \App\Models\Certificacion
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
