<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;

class CompanyController extends BaseController
{
    public function virtual()
    {
        return view('company/virtual_company');
    }

    //비상주 업체 등록
    public function registerModal()
    {
        return view('company/modal_register_company');
    }
}
