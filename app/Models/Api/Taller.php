<?php

namespace App\Models\Api;

class Taller extends \App\Models\Taller
{
    public function getRouteKeyName()
    {
        return 'id';
    }
}
