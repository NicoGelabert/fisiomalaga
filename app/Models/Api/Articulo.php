<?php

namespace App\Models\Api;

class Articulo extends \App\Models\Articulo
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
