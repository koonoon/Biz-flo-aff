<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Services\CompanyService;
use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\CompanyStaffModel;

class CompanyController extends BaseController
{
    public function virtual()
    {
        $model = new CompanyModel();

        $data['companies'] = $model->getVirtualCompanyList(); // 리스트 가져오기

        $data['success'] = session()->getFlashdata('success');
        return view('company/virtual_company', $data); // 뷰로 전달
    }

    //비상주 업체 등록
    public function registerModal()
    {
        return view('company/modal_register_company');
    }

    public function store()
    {
        $post = $this->request->getPost();

        $service = new CompanyService();

        $data = [
            'company' => [
                'company_name'       => $post['company_name'],
                'company_type'       => $post['company_type'],
                'company_occupancy'  => $post['company_occupancy'],
                'company_room'       => $post['company_room'],
                'company_businessnum'=> $post['company_businessnum'],
                'company_status'     => '1',
                'corporation_number' => $post['corporation_number'],
                'ceo_name'           => $post['ceo_name'],
                'ceo_number'         => $post['ceo_number'],
                'company_item'       => $post['company_item'],
                'company_industry'   => $post['company_industry'],
                'company_address'    => $post['company_address'],
                'resident_number'    => $post['resident_number'],
                'memo'               => $post['memo'],
                'created_at'         => date('Y-m-d H:i:s'),
            ],
            'contract' => [
                'contract_day'       => $post['contract_day'],
                'start_contract'     => $post['start_contract'],
                'end_contract'       => $post['end_contract'],
                'contract_month'     => $post['contract_month'],
                'contract_money'     => preg_replace('/[^0-9]/', '', $post['contract_money']),
                'payment_method'     => $post['payment_method'],
                'payment_day'        => $post['payment_day'],
                'payment_receipt'    => $post['payment_receipt'],
                'contract_type'      => $post['contract_type'],
                'document_type'      => $post['document_type'],
                'sales_type'         => $post['sales_type'],
                'intro_money'        => preg_replace('/[^0-9]/', '', $post['intro_money']),
                'coalition_company'  => $post['coalition_company'],
                'created_at'         => date('Y-m-d H:i:s'),
            ],
            'staffs' => [],
        ];

        $index = 0;
        while (true) {
            if (!isset($post["costaff_name_$index"])) {
                break;
            }

            $name = trim($post["costaff_name_$index"]);
            if ($name !== '') {
                $data['staffs'][] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_$index"] ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$index"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $index++;
        }


        if ($service->register($data)) {
            return redirect()->to('/company/virtual')->with('success', '등록 완료');
        } else {
            return redirect()->back()->with('error', '등록 실패. 다시 시도해주세요.');
        }
    }

}
