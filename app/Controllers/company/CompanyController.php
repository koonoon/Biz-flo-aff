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
        $search = [
            'search_type'     => $this->request->getGet('search_type'),
            'keyword'         => trim($this->request->getGet('keyword')),
            'company_type'    => $this->request->getGet('company_type'),
            'contract_type'   => $this->request->getGet('contract_type'),
            'sales_type'      => $this->request->getGet('sales_type'),
            'payment_receipt'    => $this->request->getGet('payment_receipt'),
            'payment_method'  => $this->request->getGet('payment_method'),
            'company_status'  => $this->request->getGet('company_status'),
            'date_filter_type'=> $this->request->getGet('date_filter_type'),
            'date_start'      => $this->request->getGet('date_start'),
            'date_end'        => $this->request->getGet('date_end'),
        ];

        $model = new CompanyModel();
        $data['companies'] = $model->getVirtualCompanyList($search);

        // ✅ 모든 검색값을 View에 자동 전달
        foreach ($search as $key => $value) {
            $data[$key] = $value;
        }

        $data['success'] = session()->getFlashdata('success');

        return view('company/virtual_company', $data);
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

        $companyNumber = $service->generateNextCompanyNumber();
        $contractSequence = '001';
        $contractId = $companyNumber . '-' . $contractSequence;

        $data = [
            'company' => [
                'company_name'       => $post['company_name'],
                'company_type'       => $post['company_type'],
                'company_occupancy'  => $post['company_occupancy'],
                'company_room'       => $post['company_room'],
                'company_businessnum'=> $post['company_businessnum'],
                'company_number'     => $companyNumber,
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
                'contract_id'       => $contractId,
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

    //비상주 업체 상세보기
    public function detail($id)
    {
        $model = new \App\Models\CompanyModel();
        $company = $model->getDetailById($id);

        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 업체를 찾을 수 없습니다.");
        }

        return view('company/company_info', ['company' => $company]);
    }

    // 비상주 업체 수정 폼
    public function edit($id)
    {
        $companyModel  = new CompanyModel();
        $contractModel = new ContractModel();
        $staffModel    = new CompanyStaffModel();

        $company = $companyModel->find($id);
        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 업체를 찾을 수 없습니다.");
        }

        $contract = $contractModel->where('company_id', $id)->orderBy('id', 'desc')->first();
        $staffs   = $staffModel->where('company_id', $id)->findAll();

        return view('company/edit_company', [
            'company'  => $company,
            'contract' => $contract,
            'staffs'   => $staffs,
        ]);
    }

    //비상주 업체 정보 수정
    public function update($id)
    {
        $post = $this->request->getPost();
        $service = new CompanyService();

        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $matches)) {
                $index = $matches[1];
                $staffs[] = [
                    'costaff_name'   => $post["costaff_name_$index"] ?? '',
                    'costaff_email'  => $post["costaff_email_$index"] ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$index"] ?? '',
                ];
            }
        }

        $data = [
            'company' => [
                //'company_name'        => $post['company_name'],
                'company_type'        => $post['company_type'],
                //'company_occupancy'   => $post['company_occupancy'],
                'company_room'        => $post['company_room'],
                'company_businessnum' => $post['company_businessnum'],
                'company_status'      => $post['company_status'],
                'corporation_number'  => $post['corporation_number'],
                'ceo_name'            => $post['ceo_name'],
                'ceo_number'          => $post['ceo_number'],
                'company_item'        => $post['company_item'],
                'company_industry'    => $post['company_industry'],
                //'company_address'     => $post['company_address'],
                'resident_number'     => $post['resident_number'],
                'memo'                => $post['memo'],
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
            'staffs' => $staffs,
        ];

        if ($service->update($id, $data)) {
        return redirect()->to("/company/detail/{$id}")->with('save_result', 'success');
        }
        return redirect()->back()->withInput()->with('save_result', 'fail');

    }

}
