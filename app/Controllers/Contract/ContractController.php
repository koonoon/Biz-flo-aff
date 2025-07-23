<?php

namespace App\Controllers\Contract;

use App\Controllers\BaseController;
use App\Services\ContractService;
use App\Models\ContractModel;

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
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/contracts', $newName);
            $data['document_file'] = $newName;
        }

        $success = $this->contractService->updateContract($id, $data);

        return $this->response->setJSON(['success' => $success]);
    }

    public function register()
    {
        $request = $this->request;

        $model = new ContractModel();

        $data = [
            'company_id'        => $request->getPost('company_id'),  // 필요시 hidden 필드로 넘겨야 함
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
        $file = $this->request->getFile('contract_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/contracts', $newName);
            $data['document_file'] = $newName;
        }

        if ($model->insert($data)) {
            return $this->response->setJSON(['success' => true, 'company_id' => $data['company_id']]);
        }

        return $this->response->setJSON(['success' => false, 'errors' => $model->errors()]);
    }
}
