<?php

namespace App\Services;

use App\Models\OpsModel;

class OpsService
{
    protected $OpsModel;

    public function __construct()
    {
        $this->OpsModel = new OpsModel();
    }
}
