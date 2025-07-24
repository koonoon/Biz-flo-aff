<?php

namespace App\Controllers\Contract;

use App\Controllers\BaseController;
use App\Services\ContractService;
use App\Models\ContractModel;
use App\Libraries\FileHandler;

class ContractController extends BaseController
{
    protected $contractService;

    public function __construct()
    {
        $this->contractService = new ContractService();
    }

    public function update($id)
    {
        $request = $this->request;
        $fileHandler = new FileHandler();

        $data = [
            'contract_type'     => $request->getPost('contract_type'),
            'contract_day'      => $request->getPost('contract_day'),
            'start_contract'    => $request->getPost('start_contract'),
            'end_contract'      => $request->getPost('end_contract'),
            'contract_month'    => $request->getPost('contract_month'),
            'contract_money'    => str_replace(',', '', $request->getPost('contract_money')),
            'payment_method'    => $request->getPost('payment_method'),
            'payment_day'       => $request->getPost('payment_day'),
            'payment_receipt'   => $request->getPost('payment_receipt'),
            'document_type'     => $request->getPost('document_type'),
            'sales_type'        => $request->getPost('sales_type'),
            'coalition_company' => $request->getPost('coalition_company'),
            'intro_money'       => str_replace(',', '', $request->getPost('intro_money')),
            'updated_at'        => date('Y-m-d H:i:s')
        ];

        // 파일 업로드 처리
        $file = $request->getFile('document_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile(
                $file,
                'biz_no',
                ['jpg', 'jpeg', 'png', 'pdf'],
                2048
            );

            if ($uploadedPath === false) {
                return $this->response->setJSON(['success' => false, 'message' => '파일 업로드 실패']);
            }

           $data['document_file'] = $uploadedPath; 
        }

        $success = $this->contractService->updateContract($id, $data);

        return $this->response->setJSON(['success' => $success]);
    }

    public function register()
    {
        $request = $this->request;
        $fileHandler = new FileHandler();

        $model = new ContractModel();
        $contractModel = new ContractModel();
        $companyModel = new \App\Models\CompanyModel();

        $companyId = $request->getPost('company_id');
        $company = $companyModel->find($companyId);
        $companyNumber = $company['company_number'];

        // ✅ 기존 contract_id에서 뒤 숫자 +1
        $nextSeq = $contractModel->getNextContractSequenceForCompany($companyNumber);
        $contractId = $companyNumber . '-' . $nextSeq;


        $data = [
            'company_id'        => $request->getPost('company_id'), 
            'contract_id'       => $contractId,
            'contract_day'      => $request->getPost('contract_day'),
            'start_contract'    => $request->getPost('start_contract'),
            'end_contract'      => $request->getPost('end_contract'),
            'contract_month'    => $request->getPost('contract_month'),
            'contract_money'    => str_replace(',', '', $request->getPost('contract_money')),
            'payment_method'    => $request->getPost('payment_method'),
            'payment_day'       => $request->getPost('payment_day'),
            'payment_receipt'   => $request->getPost('payment_receipt'),
            'contract_type'     => $request->getPost('contract_type'),
            'document_type'     => $request->getPost('contract_file_type'),
            'sales_type'        => $request->getPost('sales_type'),
            'coalition_company' => $request->getPost('coalition_company'),
            'intro_money'       => str_replace(',', '', $request->getPost('intro_money')),
            'created_at'        => date('Y-m-d H:i:s'),
        ];

        // 파일 업로드 처리
         $file = $request->getFile('contract_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile(
                $file,
                'biz_no', // ✅ 회원가입과 동일한 업로드 경로
                ['jpg', 'jpeg', 'png', 'pdf'],
                2048
            );

            if ($uploadedPath === false) {
                return $this->response->setJSON(['success' => false, 'message' => '파일 업로드 실패']);
            }

            $data['document_file'] = $uploadedPath; 
        }

        if ($model->insert($data)) {
            return $this->response->setJSON(['success' => true, 'company_id' => $data['company_id']]);
        }

        return $this->response->setJSON(['success' => false, 'errors' => $model->errors()]);
    }

   public function get($contractId)
{
    $model = new \App\Models\ContractModel();
    $data = $model->where('contract_id', $contractId)->first(); // ← 이 방식 권장

    if ($data) {
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $data,
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => '계약 정보 없음',
        ]);
    }
}

}
