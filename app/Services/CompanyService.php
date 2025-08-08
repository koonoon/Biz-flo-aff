<?php

namespace App\Services;

use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;
use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Database;
use CodeIgniter\Database\Exceptions\DatabaseException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CompanyService
{
    protected $companyModel;
    protected $staffModel;
    protected $roomModel;

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
        $this->staffModel   = new CompanyStaffModel();
        $this->roomModel   = new RoomModel();
    }


    //비상주 목록 페이지
    public function getVirtualCompanyList(array $search, string $sort, string $order, int $perPage, ?int $userId):array
    {
        $search['company_occupancy'] = $search['company_occupancy'] ?? 'N'; //업체 상태 비상주만

        $sortMap = [
            'start_contract'    => 'contract.start_contract',
            'end_contract'      => 'contract.end_contract',
            'contract_day'      => 'contract.contract_day',
            'company_name'      => 'company_info.company_name',
            'company_room'      => 'company_info.company_room',
            'company_status'    => 'company_info.company_status',
            'created_at'         => 'company_info.created_at',
            'company_id'        => 'company_info.id',
        ];
        $sortCol = $sortMap[$sort] ?? 'company_info.id';
        $orderDir = strtolower($order) === 'desc' ? 'DESC' : 'ASC';

        $companies = $this->companyModel->getVirtualCompanyList($search, $sortCol, $orderDir, $perPage, $userId);
        $pager = $this->companyModel->pager;

        if(!$companies) {
            return [[], $pager];
        }

        // 담당자 조회 추가
        $companiesIds = array_column($companies, 'company_id');
        $staffRows = $this->staffModel
            ->whereIn('company_id', $companiesIds)
            ->orderBy('company_id', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $bucket = [];
        foreach ($staffRows as $row) {
            $cid = (int)$row['company_id'];
            if (!isset($bucket[$cid])) $bucket[$cid] = [];
            if (count($bucket[$cid]) < 3) {
                $bucket[$cid][] = [
                    'name'  => $row['costaff_name'] ?? '',
                    'email' => $row['costaff_email'] ?? '',
                    'mobile' => $row['costaff_mobile'] ?? '',
                ];
            } 
        }

        //조회한 담당자 최대 3명까지 컬럼 추가
        foreach ($companies as &$company) {
            $cid = (int)$company['company_id'];
            $list = $bucket[$cid] ?? [];
            for ($i = 0; $i < 3; $i++) {
                $company['costaff_name_'.($i+1)]    = $list[$i]['name'] ?? '';
                $company['costaff_email_'.($i+1)]    = $list[$i]['email'] ?? '';
                $company['costaff_mobile_'.($i+1)]    = $list[$i]['mobile'] ?? '';
            }
        }
        unset($company);

        return [$companies, $pager];
    }

    // 비상주 업체 신규 등록
     public function registerVirtual(array $post, ?UploadedFile $documentFile, int $userId): bool
    {
        $companyModel  = new CompanyModel();

        // 회사번호 (company_number) 생성
        $companyNumber = $companyModel->generateNextCompanyNumberVirtual();

        // 계약번호 (contract_id) 생성 
        $contractBase = $companyNumber;

        // 파일 업로드
        $uploadedPath = null;
        if ($documentFile && $documentFile->isValid() && ! $documentFile->hasMoved()) {
            $uploadedPath = (new FileHandler())->uploadFile(
                $documentFile,
                'biz_no',
                ['jpg', 'jpeg', 'png', 'pdf'],
                1024
            );
            if ($uploadedPath === false) {
                return false;
            }
        }

        // 업체 정보
        $company = [
            'user_id'             => $userId,
            'company_name'        => $post['company_name'],
            'company_type'        => $post['company_type'],
            'company_occupancy'   => $post['company_occupancy'] ?? '',
            'company_room'        => $post['company_room'] ?? '',
            'company_businessnum' => $post['company_businessnum'] ?? '',
            'company_number'      => $companyNumber,
            'company_status'      => '1',
            'corporation_number'  => $post['corporation_number'] ?? '',
            'ceo_name'            => $post['ceo_name'] ?? '',
            'ceo_number'          => $post['ceo_number'] ?? '',
            'company_item'        => $post['company_item'] ?? '',
            'company_industry'    => $post['company_industry'] ?? '',
            'company_address'     => $post['company_address'] ?? '',
            'resident_number'     => $post['resident_number'] ?? '',
            'memo'                => $post['memo'] ?? '',
            'created_at'          => date('Y-m-d H:i:s'),
        ];

        // 계약 정보
        $contract = [
            'contract_day'      => $post['contract_day'],
            'start_contract'    => $post['start_contract'],
            'end_contract'      => $post['end_contract'],
            'contract_month'    => $post['contract_month'],
            'contract_money'    => preg_replace('/[^0-9]/', '', $post['contract_money']),
            'payment_method'    => $post['payment_method'],
            'payment_day'       => $post['payment_day'] ?? null,
            'payment_receipt'   => $post['payment_receipt'],
            'contract_type'     => $post['contract_type'],
            'document_type'     => $post['document_type'] ?? null,
            'sales_type'        => $post['sales_type'] ?? null,
            'intro_money'       => preg_replace('/[^0-9]/', '', $post['intro_money'] ?? '0'),
            'coalition_company' => $post['coalition_company'] ?? '',
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        if ($uploadedPath !== null) {
            $contract['document_file'] = $uploadedPath;
        }

        // 담당자 정보
        $staffs = [];
        $i = 0;
        while (isset($post["costaff_name_{$i}"])) {
            $name = trim($post["costaff_name_{$i}"]);
            if ($name !== '') {
                $staffs[] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_{$i}"]  ?? '',
                    'costaff_mobile' => $post["costaff_mobile_{$i}"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $i++;
        }

        return $companyModel->registerVirtual($company, $contract, $staffs);
    }

    // 비상주 업체 상세보기
    public function detailVirtual(int $companyId, ?string $contractStatus = null): ?array
    {
        $model = new CompanyModel();
        return $model->detailVirtual($companyId, $contractStatus);
    }

    //비상주 업체 정보 수정
    public function updateVirtual(int $companyId, array $payload): bool
    {
        $model = new CompanyModel();

        $company = array_filter($payload['company'] ?? [], fn($v) => $v !== null);
        $staffs = $payload['staffs'] ?? [];
        $contracts = $payload['contracts'] ?? [];
        $contractTop = $payload['contractTop'] ?? ($payload['contract'] ?? []);
        
        return $model->updateVirtual (
            $companyId,
            $company,
            $staffs,
            $contracts,
            $contractTop
        );
    }

    // 상주 업체 신규 등록 모달
    public function resideModal(int $userId): array
    {
        return $this->roomModel->resideModal($userId);
    }

    // 상주 업체 신규 등록
    public function registerReside(array $post, ?string $uploadedPath): bool
    {
        // 회사번호 생성
        $companyNumber = $this->companyModel->generateNextCompanyNumberReside('VCO-', 5);
        $toInt = static fn($v) => ($v === null || $v === '') ? null : (int)preg_replace('/[^\d-]/', '', (string)$v);

        // 데이터 가공
        $data = [
            'company' => [
                'user_id'             => auth()->user()->id,
                'company_name'        => $post['company_name']        ?? '',
                'company_type'        => $post['company_type']        ?? null,
                'company_occupancy'   => 'Y',           // 상주
                'company_room'        => $post['company_room']        ?? '',
                'room_id'             => $post['room_id'],            
                'company_number'      => $companyNumber,
                'company_status'      => '1',
                'company_businessnum' => $post['company_businessnum'] ?? null,
                'corporation_number'  => $post['corpororation_number'] ?? ($post['corporation_number'] ?? null),
                'ceo_number'          => $post['ceo_number']          ?? null,
                'ceo_name'            => $post['ceo_name']            ?? '',
                'company_item'        => $post['company_item']        ?? null,
                'company_industry'    => $post['company_industry']    ?? null,
                'company_address'     => $post['company_address']     ?? null,
                'resident_number'     => $post['resident_number']     ?? null,
                'memo'                => $post['memo']                ?? null,
                'created_at'          => date('Y-m-d H:i:s'),
            ],
            'contract' => [
                'start_contract'    => $post['start_contract']    ?? null,
                'end_contract'      => $post['end_contract']      ?? null,
                'contract_day'      => $post['contract_day']      ?? null,
                'contract_month'    => $toInt($post['contract_month'] ?? null),
                'payment_method'    => $post['payment_method']    ?? null,
                'payment_day'       => $post['payment_day']       ?? null,
                'payment_receipt'   => $post['payment_receipt']   ?? null,
                'contract_type'     => $post['contract_type']     ?? null,
                'sales_type'        => $post['sales_type']        ?? null,
                'intro_money'       => $toInt($post['intro_money'] ?? null),
                'coalition_company' => $post['coalition_company'] ?? null,
                'contract_money'    => $toInt($post['contract_money'] ?? null),
                'contract_id'       => $companyNumber . '-001',
                'created_at'        => date('Y-m-d H:i:s'),
            ],
            'staffs' => [],
        ];

        if ($uploadedPath) {
            $data['contract']['document_file'] = $uploadedPath;
        }

        // 담당자 부분
        $i = 0;
        while (isset($post["costaff_name_$i"])) {
            $name = trim((string)($post["costaff_name_$i"] ?? ''));
            if ($name !== '') {
                $data['staffs'][] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_$i"]  ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$i"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $i++;
        }
        return $this->companyModel->registerReside($data);
    }

    // 상주 업체 상세 보기
    public function detailReside(int $companyId, int $userId, ?string $filterStatus, bool $includeRooms = false): array
    {
        return $this->companyModel->detailReside($companyId, $userId, $filterStatus, $includeRooms);
    }

    // 상주 업체 수정
    public function updateReside(int $companyId, array $post): bool
    {
        helper('normalize');

        $company = [
            'room_id'             => isset($post['room_id']) ? (int)$post['room_id'] : null,
            'company_room'        => clean_str_or_null($post['company_room']        ?? null),
            'company_type'        => clean_str_or_null($post['company_type']        ?? null),
            'ceo_name'            => clean_str_or_null($post['ceo_name']            ?? null),
            'company_businessnum' => clean_str_or_null($post['company_businessnum'] ?? null),
            'corporation_number'  => clean_str_or_null($post['corporation_number']  ?? null),
            'ceo_number'          => clean_str_or_null($post['ceo_number']          ?? null),
            'resident_number'     => clean_str_or_null($post['resident_number']     ?? null),
            'company_item'        => clean_str_or_null($post['company_item']        ?? null),
            'company_industry'    => clean_str_or_null($post['company_industry']    ?? null),
            'company_address'     => clean_str_or_null($post['company_address']     ?? null),
            'memo'                => clean_str_or_null($post['memo']                ?? null),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        // 담당자 부분
        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i    = (int) $m[1];
                $name = clean_str_or_null($value);
                if ($name === null) continue;
                $staffs[] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => clean_str_or_null($post["costaff_email_$i"]  ?? null) ?? '',
                    'costaff_mobile' => clean_str_or_null($post["costaff_mobile_$i"] ?? null) ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
        }

        // 계약 부분
        $contracts = [];
        $contractsPost = $post['contracts'] ?? [];
        if (is_array($contractsPost)) {
            foreach ($contractsPost as $row) {
                $rowId = isset($row['id']) ? (int)$row['id'] : 0;
                if ($rowId <= 0) continue;

                $payload = [
                    'id'                => $rowId,
                    'contract_type'     => norm_contract_type($row['contract_type'] ?? null),
                    'contract_day'      => norm_date_or_null($row['contract_day']   ?? null),
                    'start_contract'    => norm_date_or_null($row['start_contract'] ?? null),
                    'end_contract'      => norm_date_or_null($row['end_contract']   ?? null),
                    'contract_month'    => to_int_or_null($row['contract_month']    ?? null),
                    'contract_money'    => to_int_or_null($row['contract_money']    ?? null),
                    'payment_method'    => clean_str_or_null($row['payment_method'] ?? null),
                    'payment_receipt'   => clean_str_or_null($row['payment_receipt']?? null),
                    'payment_day'       => clean_str_or_null($row['payment_day']    ?? null),
                    'sales_type'        => clean_str_or_null($row['sales_type']     ?? null),
                    'intro_money'       => to_int_or_null($row['intro_money']       ?? null),
                    'coalition_company' => clean_str_or_null($row['coalition_company'] ?? null),
                    'document_type'     => clean_str_or_null($row['document_type']  ?? null),
                    'updated_at'        => date('Y-m-d H:i:s'),
                ];
                // id는 유지하고 나머지는 null/'' 제거
                $payload = array_filter(
                    $payload,
                    fn($k) => $k === 'id' || ($payload[$k] !== null && $payload[$k] !== ''),
                    ARRAY_FILTER_USE_KEY
                );

                $contracts[] = $payload;
            }
        }

        // 상단 계약 타입
        $contractTypeTop = norm_contract_type($post['contract_type'] ?? null);

        $data = [
            'company'           => $company,
            'staffs'            => $staffs,
            'contracts'         => $contracts,
            'room_id'           => $company['room_id'] ?? null, // 방 이동 판단
            'contract_type_top' => $contractTypeTop,
        ];

        return $this->companyModel->updateReside($companyId, $data);
    }

    // 계약 추가 (상세페이지 계약 추가 버튼) 
    public function register(array $data): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 회사 저장
            $companyModel = new CompanyModel();
            $companyData = $data['company'];
            $companyModel->insert($companyData);
            $companyId = $companyModel->getInsertID();

            // 계약 저장
            $contractModel = new ContractModel();
            $contractData = $data['contract'];
            $contractData['company_id'] = $companyId;
            $contractModel->insert($contractData);

            // 담당자들 저장
            if (!empty($data['staffs'])) {
                $staffModel = new CompanyStaffModel();
                foreach ($data['staffs'] as $staff) {
                    if (!empty($staff['costaff_name'])) {
                        $staff['company_id'] = $companyId;
                        $staffModel->insert($staff);
                    }
                }
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '회사 등록 실패: ' . $e->getMessage());
            return false;
        }
    }
    // 종료 업체 관리
    public function getTerminatedCompanies(?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;
        $companies = $model->getTerminatedList(10, $searchType, $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager // ✅ 같이 리턴
        ];
    }

    // 종료 업체 관리 - 메모
    public function getCompanyById($id)
    {
        return $this->companyModel
            ->select('id, memo')
            ->where('id', $id)
            ->first();
    }

    // 종료 업체 관리 - 메모 수정
    public function updateMemo($companyId, $memo)
    {
        if (empty($companyId)) {
            log_message('error', 'updateMemo: companyId is empty');
            return false;
        }

        $updateData = ['memo' => $memo];
        $result = $this->companyModel->update($companyId, $updateData);

        if ($result === false) {
            $db = \Config\Database::connect();
            $error = $db->error();
            log_message('error', 'updateMemo DB error: ' . print_r($error, true));
        } else {
            log_message('debug', "updateMemo success: companyId={$companyId}");
        }

        return $result;
    }

    // 미수 업체 관리
    public function getReceivableCompanies(?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;

        // ✅ userId 전달
        $companies = $model->getReceivableList(10, $searchType, $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager
        ];
    }

    // 상주 업체 엑셀 업로드
    public function importResideExcel($file, int $userId)
    {
        $spreadsheet = IOFactory::load($file->getTempName());

        $companyRows = $spreadsheet->getSheet(0)->toArray();
        $contractRows = $spreadsheet->getSheet(1)->toArray();

        $companyModel  = new CompanyModel();
        $staffModel    = new CompanyStaffModel();
        $contractModel = new ContractModel();
        $roomModel     = new RoomModel();

        $db = \Config\Database::connect();
        $db->transBegin();

        $companyMap = [];

        // ✅ 시트1: 업체 정보 처리
        foreach ($companyRows as $i => $row) {
            if ($i < 7) continue;

            $roomNumber   = trim($row[0]);
            $companyRoom  = trim($row[1]);
            $companyType  = $this->mapCompanyType(trim($row[2]));
            $companyName  = trim($row[3]);

            if (!$roomNumber || !$companyRoom || !$companyName || !$companyType) continue;

            $room = $roomModel->where('room_number', $roomNumber)->first();
            if (!$room) throw new \Exception("존재하지 않는 룸번호입니다: {$roomNumber}");

            $exists = $companyModel->where('company_room', $companyRoom)->first();
            if ($exists) throw new \Exception("이미 등록된 호수입니다: {$companyRoom}");

            $companyModel->insert([
                'room_id'             => $room['id'],
                'company_room'        => $companyRoom,
                'company_type'        => $companyType,
                'company_name'        => $companyName,
                'ceo_name'            => trim($row[4]),
                'company_businessnum' => trim($row[5]),
                'corporation_number'  => trim($row[6]),
                'resident_number'     => trim($row[7]),
                'company_industry'    => trim($row[8]),
                'company_item'        => trim($row[9]),
                'ceo_number'          => trim($row[10]),
                'ceo_email'           => trim($row[11]),
                'company_address'     => trim($row[12]),
                'memo'                => trim($row[13]),
                'user_id'             => $userId,
            ]);

            $companyId = $companyModel->getInsertID();
            $companyMap[$companyRoom . '|' . $companyName] = $companyId;
            
            $roomModel->update($room['id'], ['room_status' => 'F']);
            
            for ($j = 0; $j < 3; $j++) {
                $name  = trim($row[13 + $j * 3]);
                $email = trim($row[14 + $j * 3]);
                $phone = trim($row[15 + $j * 3]);

                if ($name || $email || $phone) {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $name,
                        'costaff_email'  => $email,
                        'costaff_mobile' => $phone,
                    ]);
                }
            }
        }

        // ✅ 시트2: 계약 정보 처리
        foreach ($contractRows as $i => $row) {
            if ($i < 8) continue;

            $companyRoom = isset($row[0]) ? trim($row[0]) : '';
            $companyName = isset($row[1]) ? trim($row[1]) : '';
            $key = $companyRoom . '|' . $companyName;
            if (!$companyRoom || !$companyName) {
                log_message('error', "[엑셀] 계약정보 키 생성 실패 - companyRoom: {$companyRoom}, companyName: {$companyName}");
                continue;
            }

            log_message('debug', '[엑셀] 계약 시트 키: ' . $key);
            log_message('debug', '[엑셀] 등록된 회사 키 목록: ' . json_encode(array_keys($companyMap), JSON_UNESCAPED_UNICODE));

            if (!isset($companyMap[$key])) {
                throw new \Exception("계약정보에 등록되지 않은 업체입니다: {$companyRoom} ({$companyName})");
            }

            $contractModel->insert([
                'company_id'        => $companyMap[$key],
                'contract_day'      => $this->toDate($row[2]),
                'start_contract'    => $this->toDate($row[3]),
                'end_contract'      => $this->toDate($row[4]),
                'contract_money'    => $this->toInt($row[5]),
                'payment_method'    => $this->mapPaymentMethod($row[6]),
                'contract_type'     => $this->mapContractType($row[7]),
                'contract_month'    => (int) $row[8],
                'payment_receipt'   => $this->mapReceipt($row[9]),
                'document_type'     => $this->mapDocType($row[10]),
                'sales_type'        => $this->mapSalesType($row[11]),
                'coalition_company' => trim($row[12]),
                'intro_money'       => $this->toInt($row[13]),
            ]);
        }

        $db->transCommit();
        return count($companyMap);
    }

    private function toDate($val)
    {
        return !empty($val) ? date('Y-m-d', strtotime($val)) : null;
    }

    private function toInt($val)
    {
        return (int) str_replace([',', '₩'], '', trim($val));
    }

    private function mapCompanyType($val)
    {
        return match(trim($val)) {
            '법인사업자' => 'C',
            '개인사업자' => 'P',
            '기타'       => 'E',
            default => null,
        };
    }

    private function mapPaymentMethod($val)
    {
        return match(trim($val)) {
            '자동이체' => 'A',
            '카드' => 'C',
            '계좌이체' => 'B',
            '방문카드' => 'V',
            '자사몰' => 'J',
            '스마트스토어' => 'S',
            default => null,
        };
    }

    private function mapContractType($val)
    {
        return match(trim($val)) {
            '신규' => 1,
            '이전' => 2,
            '연장' => 3,
            '재계약' => 4,
            '종료' => 5,
            '미수' => 6,
            default => null,
        };
    }

    private function mapReceipt($val)
    {
        return match(trim($val)) {
            '세금계산서' => 2,
            '현금영수증' => 3,
            '미발행'     => 1,
            default => null,
        };
    }

    private function mapDocType($val)
    {
        return match(trim($val)) {
            '전자계약' => 'E',
            '서면계약' => 'P',
            '미작성'   => 'N',
            default => null,
        };
    }

    private function mapSalesType($val)
    {
        return match(trim($val)) {
            '외부로소개(개인)' => 'IP',
            '외부로소개(법인)' => 'IC',
            '외부소개(개인)'   => 'RP',
            '외부소개(법인)'   => 'RC',
            '자체'            => 'SF',
            '부가서비스'      => 'SE',
            default => null,
        };
    }
}
