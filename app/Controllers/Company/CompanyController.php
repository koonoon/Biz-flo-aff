<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Services\CompanyService;
use App\Services\ContractService;
use App\Services\RoomService;
use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;
use CodeIgniter\Shield\Models\UserModel;
use function auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
helper(['auth', 'form']);
class CompanyController extends BaseController
{
    protected $companyService;
    protected $companyModel;

    protected $contractService;
    protected $roomService;

    public function __construct()
    {
        $this->companyService = new CompanyService();
        $this->contractService = new ContractService();
        $this->roomService = new RoomService();
    }

    // 비상주 업체 목록
    public function getVirtualCompanyList()
    {
        $search = [
            'search_type'      => $this->request->getGet('search_type'),
            'keyword'          => trim($this->request->getGet('keyword')),
            'company_type'     => $this->request->getGet('company_type'),
            'contract_type'    => $this->request->getGet('contract_type'),
            'sales_type'       => $this->request->getGet('sales_type'),
            'payment_receipt'  => $this->request->getGet('payment_receipt'),
            'payment_method'   => $this->request->getGet('payment_method'),
            'company_status'   => $this->request->getGet('company_status'),
            'date_filter_type' => $this->request->getGet('date_filter_type'),
            'date_start'       => $this->request->getGet('date_start'),
            'date_end'         => $this->request->getGet('date_end'),
            'company_occupancy'=> 'N',
        ];

        $sort  = $this->request->getGet('sort') ?? 'company_id';
        $order = $this->request->getGet('order') === 'asc' ? 'asc' : 'desc';

        $userId = auth()->user()->id ?? null;
        $perPage     = 10;
        
        [$companies, $pager] = $this->companyService
            ->getVirtualCompanyList($search, $sort, $order, $perPage, $userId);

        $data = [
            'companies'     => $companies,
            'pager'         => $pager,
            'sort'          => $sort,
            'order'         => $order,
            'success'       => session()->getFlashdata('success'),
        ] + $search;

        if ($this->request->isAJAX()) {
            return view('partials/virtual_company_partials', $data);
        }
        return view('company/virtual_company', $data);
    }

    //비상주 업체 등록 모달
    public function virtualregisterModal()
    {
        return view('modal/virtual_register');
    }

    // 비상주 업체 신규 등록
    public function registerVirtual()
    {
        $rules = [
            'company_name'    => 'required|min_length[2]|max_length[100]',
            'company_type'    => 'required|in_list[P,C,E]',
            'contract_day'    => 'required|valid_date[Y-m-d]',
            'start_contract'  => 'required|valid_date[Y-m-d]',
            'end_contract'    => 'required|valid_date[Y-m-d]',
            'contract_money'  => 'required'
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error','유효성 검사 실패');
        }

        $post       = $this->request->getPost();
        $documentFile = $this->request->getFile('document_file');

        $ok = $this->companyService->registerVirtual($post, $documentFile, auth()->user()->id);

        return $ok 
            ? redirect()->to('company/virtual')->with('success','등록완료')
            : redirect()->back()->withInput()->with('error','등록 실패. 다시 시도해주세요.');
    }

    //비상주 업체 상세보기
    public function detailVirtual($id)
    {
        $filterStatus = $this->request->getGet('contract_status') ?: null;

        $detail = $this->companyService->detailVirtual($id, $filterStatus);
        if (!$detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('해당 업체를 찾을 수 없습니다.');
        }

        return view('company/virtual_company_detail', [
            'company'            => $detail['company'],
            'contracts'          => $detail['contracts'],
            'latestContract'     => $detail['latestContract'],
            'latestContractType' => $detail['latestContractType'],
            'staffs'             => $detail['staffs'],
            'filterStatus'       => $filterStatus,
        ]);
    }

    //비상주 업체 정보 수정
    public function updateVirtual($id)
    {
        $post    = $this->request->getPost();
        // 담당자 파싱
        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i = (int)$m[1];
                $name = trim($post["costaff_name_$i"] ?? '');
                if($name !== ''){
                    $staffs[] = [
                        'costaff_name'   => $name,
                        'costaff_email'  => $post["costaff_email_$i"]  ?? '',
                        'costaff_mobile' => $post["costaff_mobile_$i"] ?? '',
                    ];
                }
            }
        }
        // 서비스에 전달
        $payload = [
            'company' => [
                'company_type'        => $post['company_type']        ?? null,
                'company_businessnum' => $post['company_businessnum'] ?? null,
                'corporation_number'  => $post['corporation_number']  ?? null,
                'ceo_name'            => $post['ceo_name']            ?? null,
                'ceo_number'          => $post['ceo_number']          ?? null,
                'company_item'        => $post['company_item']        ?? null,
                'company_industry'    => $post['company_industry']    ?? null,
                'resident_number'     => $post['resident_number']     ?? null,
                'memo'                => $post['memo']                ?? null,
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
            'staffs'   => $staffs,
            'contractTop' => [
                'contract_type' => $post['contract_type'] ?? null, 
            ],
            'contracts'        => $post['contracts'] ?? [],
        ];

        $ok = $this->companyService->updateVirtual($id, $payload);

        return $ok
            ? redirect()->to("/company/detail/{$id}")->with('save_result','success')
            : redirect()->back()->withInput()->with('save_result','fail');
    }

    // 상주 / 비상주 상세페이지 계약부분 필터링
    public function getFilteredContracts(int $companyId)
    {
        $statusRaw = $this->request->getGet('contract_status');
        $userId    = (int)(auth()->id() ?? 0);

        $contracts = $this->contractService
            ->getFilteredContractsForCompany($companyId, $statusRaw, $userId);

        return view('partials/contract_type_partials', ['contracts' => $contracts]);
    }

    //상주 업체 목록
    public function getResideCompanyList()
    {
        $q = [
            'sort'       => $this->request->getGet('sort') ?? 'room_number',
            'order'      => $this->request->getGet('order') ?? 'asc',
            'searchType' => $this->request->getGet('search_type'),
            'keyword'    => trim((string)$this->request->getGet('keyword')),
            'perPage'    => (int)($this->request->getGet('per_page') ?? 10),
        ];

        $userId = (int)(auth()->id() ?? 0);

        [$rows, $pager, $norm] = $this->roomService->getResideCompanyList($q, $userId);

        $data = [
            'resideCompanies' => $rows,
            'pager'           => $pager,
            'sort'            => $norm['sort'],
            'order'           => $norm['order'],
            'search_type'     => $norm['searchType'],
            'keyword'         => $norm['keyword'],
            'perPage'         => $norm['perPage'],
        ];

        if ($this->request->isAJAX()) {
            return view('partials/reside_company_partials', $data);
        }
        return view('company/reside_company', $data);
    }

    // 상주 업체 신규 등록 모달
    public function resideModal()
    {
        $userId = (int)(auth()->id() ?? 0);

        $userId = auth()->user()->id ?? null;
        $rooms = $this->companyService->resideModal($userId);

        return view('modal/reside_register', [
            'rooms' => $rooms
        ]);
    }

    // 상주 업체 신규 등록
    public function registerReside()
    {
        $post = $this->request->getPost();
        $fileHandler = new \App\Libraries\FileHandler();
        $service = new \App\Services\CompanyService();

        // 파일 업로드
        $uploadedPath = null;
        $documentFile = $this->request->getFile('document_file');
        if ($documentFile && $documentFile->isValid() && !$documentFile->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile($documentFile, 'biz_no', ['jpg','jpeg','png','pdf'], 1024);
            if ($uploadedPath === false) {
                return redirect()->back()->withInput()->with('error', '파일 업로드 실패');
            }
        }

        // 필수값
        if (empty($post['room_id'])) {
            return redirect()->back()->withInput()->with('error', '입주 룸을 선택하세요.');
        }

        // 단일 메서드 호출 (가공 + 저장)
        $ok = $service->registerReside($post, $uploadedPath);

        if ($ok) {
            return redirect()->to('/company/reside')->with('success', '상주 업체 등록 완료');
        }
        return redirect()->back()->withInput()->with('error', '등록 실패');
    }


    // 상주 업체 상세보기
    public function detailReside($id)
    {
        $userId       = auth()->user()->id ?? null;
        $filterStatus = $this->request->getGet('contract_status');

        $service = new \App\Services\CompanyService();

        [$company, $contracts, $latestContract, $staffs, $roomList] =
            $service->detailReside($id, $userId, $filterStatus, true); // true → 공실도 포함

        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 상주 업체를 찾을 수 없습니다.");
        }

        return view('company/reside_company_detail', [
            'company'            => $company,
            'contracts'          => $contracts,
            'filterStatus'       => $filterStatus,
            'latestContract'     => $latestContract,
            'latestContractType' => $latestContract['contract_type'] ?? null,
            'staffs'             => $staffs,
            'roomList'           => $roomList,
        ]);
    }

    //상주 업체 수정
    public function updateReside(int $id)
    {
        $post    = $this->request->getPost();
        $service = new \App\Services\CompanyService();

        $ok = $service->updateReside($id, $post);

        if ($ok) {
            $resp = redirect()->to(site_url('company/reside-detail/' . $id))
                            ->with('save_result', 'success');
            return $resp;
        }

        return redirect()->back()->withInput()->with('save_result', 'fail');
    }

    // 종료 업체 관리 리스트
    public function terminatedList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // ✅ 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getTerminatedCompanies($searchType, $keyword, $userId);

        // ✅ 필요하면 그대로 변수 넣어줌
        $data['search_type'] = $searchType;
        $data['keyword'] = $keyword;

        return view('company/terminated_company', $data);
    }

    // 종료 업체 관리 - 메모 받아오기
    public function getMemoModal()
    {
        $id = $this->request->getGet('id');
        $company = $this->companyService->getCompanyById($id);

        // alias 처리 (필요 없으면 생략 가능)
        if (!isset($company['id']) && isset($company['company_id'])) {
            $company['id'] = $company['company_id'];
        }

        return view('modal/memo', ['row' => $company]);
    }

    // 종료 업체 관리 - 메모 수정
    public function updateMemo()
    {
        $companyId = $this->request->getPost('id');
        $memo = $this->request->getPost('memo');
        log_message('debug', "updateMemo called with id: {$companyId}, memo: {$memo}");
        $result = $this->companyService->updateMemo($companyId, $memo);

        return $this->response->setJSON(['success' => (bool)$result]);
    }

    public function extension()
    {
        $request = service('request');
        $filters = [
            'company_type'   => $request->getGet('company_type'),
            'search_type'    => $request->getGet('search_type'),
            'keyword'        => trim($request->getGet('keyword')),
            'extend_months'  => (int) ($request->getGet('extend_months') ?? setting('Extend.StandardMonths') ?? 1),
        ];

        // 주차 관련 계산 추가

        $today = new \DateTimeImmutable();
        $endDate = $today->modify("+{$filters['extend_months']} months");

        $totalDays = $today->diff($endDate)->days;
        $totalWeeks = (int) ceil($totalDays / 7);

        $period = $request->getGet('period') ?? 'week1';
        preg_match('/week(\d+)/', $period, $matches);
        $weekIndex = isset($matches[1]) ? (int)$matches[1] : 1;

        $filters['start_range'] = $today->modify('+' . ($weekIndex - 1) . ' weeks')->format('Y-m-d');
        $filters['end_range']   = $today->modify('+' . $weekIndex . ' weeks')->format('Y-m-d');

        // 📌 모델 호출
        $model = new \App\Models\CompanyModel();
        $data['companies'] = $model->getExtensionCompanyList($filters, 10);
        $data['pager']     = $model->pager;

        // 📌 뷰에 필요한 값 전달
        $model = new \App\Models\CompanyModel();

        $userId = auth()->user()->id ?? null;
        $data['companies'] = $model->getExtensionCompanyList($filters, 10, $userId);
        $data['pager']     = $model->pager;

        $data['filters']      = $filters;
        $data['period']       = $period;
        $data['totalWeeks']   = $totalWeeks;

        return view('company/extension_company', $data);
    }

    //연장업체 메모 수정
    public function updatextensionMemo(int $id = 0)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request.',
            ]);
        }

        if ($id <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '잘못된 요청입니다. (id 확인)',
            ]);
        }

        // FormData 기준
        $memo = trim((string) $this->request->getPost('memo'));
        if ($memo === '') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '메모를 입력해주세요.',
            ]);
        }

        $model = model(CompanyModel::class); // ✅ 연장 업체 테이블이면 해당 모델로 교체
        $ok = $model->update($id, ['memo' => $memo]);

        if (! $ok) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '메모 저장에 실패했습니다.',
                'errors'  => $model->errors(),
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'memo'   => $memo,
            'csrf'   => [
                'name' => csrf_token(),
                'hash' => csrf_hash(),
            ],
        ]);
    }

    // 미수 업체 관리 리스트
    public function receivableList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // ✅ 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getReceivableCompanies($searchType, $keyword, $userId);

        // ✅ 필요하면 그대로 변수 넣어줌
        $data['search_type'] = $searchType;
        $data['keyword'] = $keyword;

        return view('company/receivable_company', $data);
    }

    private function norm($v): string 
    {
        $s = (string)$v;
        $s = preg_replace('/\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s); // NBSP/제로폭 제거
        return trim($s);
    }
    private function s($row, $i){ return trim((string)($row[$i] ?? '')); }           // 문자열
    private function onlyDigits($s){ return preg_replace('/\D+/', '', (string)$s); } // 숫자만
    private function isEmail($s){ return $s && filter_var($s, FILTER_VALIDATE_EMAIL); }
    private const REQ_COMPANY_BASE = [0 => '호수', 1 => '사업자유형', 2 => '사업자명', 3 => '대표자명'];
    private const REQ_CONTRACT = [
        0 => '호수', 1 => '사업자명', 2 => '계약일', 3 => '계약시작일', 4 => '계약만료일',
        5 => '결제금액', 6 => '결제수단', 7 => '상태'
    ];
    private function normRoom(?string $s): string {
        $s = trim((string)$s);
        if (function_exists('mb_convert_kana')) $s = mb_convert_kana($s, 'as', 'UTF-8'); // 전각→반각
        $s = preg_replace('/\s+/', '', $s);                  // 공백 제거
        return preg_replace('/(호실|호수|호)$/u', '', $s);    // '호/호실/호수' 제거 → "1001호" ≡ "1001"
    }
    //엑셀 업로드
   public function excelUpload()
    {
        try {
            $file = $this->request->getFile('excel_file');
            if (!$file || !$file->isValid()) {
                session()->setFlashdata([
                    'excel_status'  => 'system_error',
                    'excel_message' => '엑셀 파일이 유효하지 않습니다.'
                ]);
                return redirect()->back();
            }

            $spreadsheet = IOFactory::load($file->getTempName());

            $db = \Config\Database::connect();
            $db->transBegin();

            $companyModel  = new CompanyModel($db);
            $staffModel    = new CompanyStaffModel($db);
            $contractModel = new ContractModel($db);

            // ===== 시트1: 업체정보 =====
            $companySheet = $spreadsheet->getSheet(0);
            $companyRows  = $companySheet->toArray();
            $companyMap   = [];

            $errorsCompany = [];
            $insertedCount = 0;
            
            $roomsToCheckNorm = [];
            foreach ($companyRows as $i => $row) {
                if ($i < 5) continue;
                $room  = trim((string)($row[0] ?? ''));
                $ctype = $this->mapCompanyType($row[1] ?? '');
                $name  = trim((string)($row[2] ?? ''));
                if ($room === '' && ($row[1] ?? '') === '' && $name === '') continue; // 완전 빈 줄
                if ($room === '' || $ctype === null || $name === '') continue;        // 필수 미충족은 제외
                $roomsToCheckNorm[] = $this->normRoom($room);
            }
            $roomsToCheckNorm = array_values(array_unique($roomsToCheckNorm));

            $existingRoomsNorm = [];
            if ($roomsToCheckNorm) {
                $db = \Config\Database::connect();
                $in = implode(',', array_fill(0, count($roomsToCheckNorm), '?'));
                // DB에 저장된 값에서 공백/‘호’ 제거 후 비교
                $params = array_merge([auth()->id()], $roomsToCheckNorm);
                $sql  = "SELECT company_room
                        FROM company_info
                        WHERE user_id = ?
                        AND REPLACE(REPLACE(company_room,' ',''),'호','') IN ($in)";
                $rows = $db->query($sql, $params)->getResultArray();
                foreach ($rows as $r) {
                    $existingRoomsNorm[$this->normRoom($r['company_room'] ?? '')] = true;
                }
            }
            /* 같은 엑셀 파일 내 중복 추적 */
            $seenRoomNormInFile = [];

            foreach ($companyRows as $i => $row) {
                if ($i < 5) continue; // 헤더 5행 스킵
                $excelRowNo = $i + 1;

                $room         = $this->s($row, 0);
                $roomNorm    = $this->normRoom($room);
                $ctypeMapped  = $this->mapCompanyType($row[1] ?? '');
                $cTypeLabel   = $this->s($row, 1);
                $name         = $this->s($row, 2);
                $ceoEmail     = $this->s($row, 10);
                $bizRaw       = $this->s($row, 4);
                $corpRaw      = $this->s($row, 5);

                // 완전 빈 줄은 무시
                if ($room === '' && $cTypeLabel === '' && $name === '') continue;

                // 1) 필수값 누락 체크
                $missing = [];
                foreach (self::REQ_COMPANY_BASE as $idx => $label) {
                    if ($this->s($row, $idx) === '') $missing[] = $label;
                }
                if ($ctypeMapped === null) { // 매핑 실패도 필수 누락 취급
                    $missing[] = '사업자유형(값 불일치)';
                }
                // 개인/법인에 따른 식별번호 필수
                $isCorp = ($ctypeMapped === 'C'); // 프로젝트의 실제 매핑값에 맞게 조정
                if ($isCorp) {
                    if ($corpRaw === '') $missing[] = '법인등록번호';
                } else {
                    if ($bizRaw === '')  $missing[] = '사업자등록번호';
                }
                if (!empty($missing)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '필수값 누락: '.implode(', ', $missing)];
                    continue;
                }

                // 2) 형식 체크
                // 사업자/법인등록번호 형식(숫자-하이픈 허용)
                if ($bizRaw !== '' && !preg_match('/^\d{3}-?\d{2}-?\d{5}$/', $bizRaw)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 사업자등록번호(예: 123-45-67890)'];
                    continue;
                }
                if ($corpRaw !== '' && !preg_match('/^\d{4}-?\d{2}-?\d{6}-?\d$/', $corpRaw)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 법인등록번호(예: 1234-12-123456-1)'];
                    continue;
                }
                if ($ceoEmail !== '' && !$this->isEmail($ceoEmail)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 대표자 이메일'];
                    continue;
                }
                if (isset($existingRoomsNorm[$roomNorm]) || isset($seenRoomNormInFile[$roomNorm])) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '중복: 호수'];
                    continue; // 저장하지 않음
                }

                // 3) 통과 → 회사 저장
                $companyId = $companyModel->insert([
                    'user_id'              => auth()->id(),
                    'company_room'         => $room,
                    'company_type'         => $ctypeMapped,
                    'company_name'         => $name,
                    'ceo_name'             => $this->s($row, 3),
                    'company_businessnum'  => $bizRaw,
                    'corporation_number'   => $corpRaw,
                    'resident_number'      => explode('-', (string)($row[6] ?? ''))[0] ?? null,
                    'resident_number_back' => explode('-', (string)($row[6] ?? ''))[1] ?? null,
                    'company_industry'     => $this->s($row, 7),
                    'company_item'         => $this->s($row, 8),
                    'ceo_number'           => $this->s($row, 9),
                    'ceo_email'            => $ceoEmail,
                    'company_address'      => $this->s($row, 11),
                    'memo'                 => $this->s($row, 21),
                    'company_occupancy'    => 'N',
                    'company_status'       => 1,
                    'created_at'           => date('Y-m-d H:i:s'),
                ], true);

                $insertedCount++;
                $key = $this->normRoom($room) . '|' . $this->norm($name);
                $companyMap[$key] = $companyId;
                $seenRoomNormInFile[$roomNorm] = true;

                // 담당자 1~3 (선택) — 기존 로직 그대로
                if ($this->s($row, 12) !== '') {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 12),
                        'costaff_email'  => $this->s($row, 13),
                        'costaff_mobile' => $this->s($row, 14),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
                if ($this->s($row, 15) !== '') {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 15),
                        'costaff_email'  => $this->s($row, 16),
                        'costaff_mobile' => $this->s($row, 17),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
                if ($this->s($row, 18) !== '') { // 인덱스 보정(18~20)
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 18),
                        'costaff_email'  => $this->s($row, 19),
                        'costaff_mobile' => $this->s($row, 20),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // ===== 시트2: 계약정보 =====
            $contractSheet  = $spreadsheet->getSheet(1);
            $contractRows   = $contractSheet->toArray();
            $contractModel  = new ContractModel();

            $errorsContract = [];

            foreach ($contractRows as $i => $row) {
                if ($i < 5) continue;
                $excelRowNo = $i + 1;

                $room2 = $this->normRoom($row[0] ?? '');
                $name2 = $this->norm($row[1] ?? '');
                if ($room2 === '' && $name2 === '') continue;

                // 1) 필수값 누락
                $missing = [];
                foreach (self::REQ_CONTRACT as $idx => $label) {
                    if ($this->s($row, $idx) === '') $missing[] = $label;
                }
                if (!empty($missing)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '필수값 누락: '.implode(', ', $missing)];
                    continue;
                }

                // 2) 시트1 매칭 실패
                $key = $room2.'|'.$name2;
                if (!isset($companyMap[$key])) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 시트1과 업체 매칭 실패'];
                    continue;
                }

                // 3) 형식 체크
                $contractDay   = $this->toDate($row[2] ?? '');
                $startContract = $this->toDate($row[3] ?? '');
                $endContract   = $this->toDate($row[4] ?? '');
                if ($contractDay === null || $startContract === null || $endContract === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 날짜(계약일/시작/만료)'];
                    continue;
                }

                if (!preg_match('/^\d+(?:,\d{3})*$/', $this->s($row, 5))) { // 330,000 형태 허용
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 결제금액(숫자)'];
                    continue;
                }

                $payMethod = $this->mapPaymentMethod($row[6] ?? '');
                $status    = $this->mapContractType($row[7] ?? ''); // 예시: 상태 매핑 함수 별도면 교체
                if ($payMethod === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 결제수단'];
                    continue;
                }
                if ($status === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 상태'];
                    continue;
                }

                // 선택 필드 형식(있으면 검사)
                $month = $this->s($row, 8);
                if ($month !== '' && !ctype_digit($month)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 계약기간(월)'];
                    continue;
                }
                $intro = $this->s($row, 13);
                if ($intro !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $intro)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 중개수수료(숫자)'];
                    continue;
                }

                // 4) 통과 → 계약 저장
                $contractModel->insert([
                    'company_id'        => $companyMap[$key],
                    'contract_day'      => $contractDay,
                    'start_contract'    => $startContract,
                    'end_contract'      => $endContract,
                    'contract_money'    => (int)str_replace(',', '', $this->s($row, 5)),
                    'payment_method'    => $payMethod,
                    'contract_type'     => $status,
                    'contract_month'    => (int)($month ?: 0),
                    'payment_receipt'   => $this->mapReceipt($row[9] ?? ''),
                    'document_type'     => $this->mapDocType($row[10] ?? ''),
                    'document_file'     => null,
                    'sales_type'        => $this->mapSalesType($row[11] ?? ''),
                    'coalition_company' => $this->s($row, 12),
                    'intro_money'       => (int)str_replace(',', '', $intro ?: '0'),
                    'created_at'        => date('Y-m-d H:i:s'),
                ]);
            }

            // ===== 결과 =====
            if (!empty($errorsCompany) || !empty($errorsContract)) {
                $db->transRollback();
                session()->setFlashdata([
                    'excel_status'                => 'excel_error',
                    'excel_error_company_detail'  => $errorsCompany,
                    'excel_error_contract_detail' => $errorsContract,
                ]);
                return redirect()->back();
            }

            $db->transCommit();

            session()->setFlashdata([
                'excel_status' => 'success',
                'excel_count'  => $insertedCount,
            ]);
            return redirect()->back();

        } catch (\Throwable $e) {
            if (isset($db) && $db->transStatus() !== false) {
                $db->transRollback();
            }
            session()->setFlashdata([
                'excel_status'  => 'system_error',
                'excel_message' => '파일 처리 중 알 수 없는 오류가 발생했습니다.',
            ]);
            return redirect()->back();
        }
    }

    private function toInt($val)
    {
        return (int) str_replace([',', '₩'], '', trim($val));
    }

    private function toDate($val)
    {
        return !empty($val) ? date('Y-m-d', strtotime($val)) : null;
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

    // 엑셀 양식 다운로드
    public function downloadTemplate()
    {
        $path = FCPATH . 'assets/templates/virtual_company_template.xlsx'; // 실제 경로/파일명으로 변경
        if (!is_file($path)) {
            return redirect()->back()->with('error', '양식 파일을 찾을 수 없습니다.');
        }
        return $this->response->download($path, null);
    }

    // 상주 업체 엑셀 업로드
    public function excelUploadReside() 
    {
        try {
            $file = $this->request->getFile('excel_file');

            if (!$file || !$file->isValid()) {
                throw new \Exception('엑셀 파일이 유효하지 않습니다.');
            }

            $service = new CompanyService();
            $insertCount = $service->importResideExcel($file, auth()->id());

            session()->setFlashdata([
                'excel_status'  => 'success',
                'excel_count'   => $insertCount,
                'excel_message' => '엑셀 업로드가 완료되었습니다.'
            ]);

            return redirect()->back();
        } catch (\Throwable $e) {
            log_message('error', '[업로드 실패] ' . $e->getMessage());

            session()->setFlashdata([
                'excel_status'  => 'system_error',
                'excel_message' => '엑셀 업로드 오류: ' . $e->getMessage()
            ]);

            return redirect()->back();
        }
    }


}