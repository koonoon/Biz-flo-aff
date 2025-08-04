<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelUploadController extends BaseController
{
    public function form()
    {
        return view('excel_upload_form');
    }

    public function upload()
    {
        $file = $this->request->getFile('excel_file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', '파일 업로드에 실패했습니다.');
        }

        $spreadsheet = IOFactory::load($file->getTempName());

        foreach ($spreadsheet->getSheetNames() as $index => $sheetName) {
            $sheet = $spreadsheet->getSheet($index);
            $rows = $sheet->toArray();

            if (count($rows) < 2) continue;

            switch (trim($sheetName)) {
                case '고객':
                    $model = new \App\Models\CustomerModel();
                    foreach ($rows as $i => $row) {
                        if ($i === 0) continue; // 헤더 생략
                        $model->insert([
                            'name' => $row[0],
                            'email' => $row[1],
                            'phone' => $row[2],
                        ]);
                    }
                    break;

                case '상품':
                    $model = new \App\Models\ProductModel();
                    foreach ($rows as $i => $row) {
                        if ($i === 0) continue;
                        $model->insert([
                            'product_name' => $row[0],
                            'price' => $row[1],
                            'stock' => $row[2],
                        ]);
                    }
                    break;

                default:
                    // 필요 시 다른 시트 처리
                    break;
            }
        }

        return redirect()->to('/excel-upload')->with('success', '엑셀 업로드 완료!');
    }
}
