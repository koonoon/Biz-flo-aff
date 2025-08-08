<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content'); ?>

<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">상주 업체 관리</h4>
    </div>
    <input type="hidden" id="csrfTokenField" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
    <div id="searchFilterArea" class="mg-t-20">

        <!-- 검색박스 줄 -->
        <div class="form-group">
            <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom">
                <select id="searchTypeSelect" name="search_type" class="form-control wd-150 ht-40">
                    <option value="name_all" <?= ($search_type ?? '') === 'name_all' ? 'selected' : '' ?>>이름</option>
                    <option value="company_name" <?= ($search_type ?? '') === 'company_name' ? 'selected' : '' ?>>사업자명
                    </option>
                    <option value="company_room" <?= ($search_type ?? '') === 'company_room' ? 'selected' : '' ?>>호수
                    </option>
                </select>

                <input type="text" id="keywordInput" class="vir_keyword" name="keyword"
                    class="form-control mg-l-10 ht-40" placeholder="사업자명을 입력해주세요." value="<?= esc($keyword ?? '') ?>">
                <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                <button type="button" class="btn btn-primary vir_search" id="btnSearchCompany">검색</button>
                <a href="<?= site_url('company/reside') ?>" class="btn btn-secondary mg-r-5"
                        id="btnResetFilters">초기화</a>

                <div class="d-flex ml-auto gap-2 edit-top">
                    <button class="btn btn-success btn-sm roomset">+ 룸 세팅</button>
                    <button type="button" class="btn btn-success btn-sm reside_excel">+ 엑셀 대량 등록</button>
                    <button type="button" class="btn btn-primary btn-sm" id="btnOpenResideModal"
                        data-url="<?= site_url('company/reside-modal') ?>">+ 상주 업체 신규 등록</button>
                </div>
            </div>
        </div>
        </form>
    </div>

    <div class="br-section-wrapper shadow-bottom">
        <div class="table-responsive" id="companyTableWrapper">
            <table class="table table-bordered table-hover tx-center vir-table">
                <thead class="custom-bg-gray">
                    <tr>
                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm" data-toggle="modal"
                                data-target="#columnSettingsModalReside">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="room_number">룸번호</th>
                        <th data-col="room_type">룸타입</th>
                        <th data-col="room_status">룸상태</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="contract_type">계약상태</th>
                        <th data-col="start_contract"
                            class="sortable <?= ($sort === 'start_contract') ? ($order === 'asc' ? 'sorted-asc' : 'sorted-desc') : '' ?>">
                            <a
                                href="<?= site_url('company/reside') . '?' . http_build_query(array_merge($_GET, ['sort' => 'start_contract', 'order' => ($sort === 'start_contract' && $order === 'asc') ? 'desc' : 'asc'])) ?>">
                                계약 시작일
                            </a>
                        </th>
                        <th data-col="end_contract"
                            class="sortable <?= ($sort === 'end_contract') ? ($order === 'asc' ? 'sorted-asc' : 'sorted-desc') : '' ?>">
                            <a
                                href="<?= site_url('company/reside') . '?' . http_build_query(array_merge($_GET, ['sort' => 'end_contract', 'order' => ($sort === 'end_contract' && $order === 'asc') ? 'desc' : 'asc'])) ?>">
                                계약 만료일
                            </a>
                        </th>
                        <th data-col="company_status">업체상태</th>
                        <th data-col="company_number">고유번호</th>
                        <th data-col="company_type">사업자유형</th>
                        <th data-col="payment_day">결제일</th>
                        <th data-col="contract_money">결제금액</th>
                        <th data-col="payment_method">결제수단</th>
                        <th data-col="payment_receipt">계산서발행</th>
                        <th data-col="contract_month">계약기간(월)</th>
                        <th data-col="company_item">업종</th>
                        <th data-col="company_industry">업태</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="corporation_number">법인등록번호</th>
                        <th data-col="ceo_name">대표자명</th>
                        <th data-col="ceo_number">대표자연락처</th>
                        <th data-col="company_address">신규계약주소</th>
                        <th data-col="sales_type">매출구분</th>
                        <th data-col="intro_money">중개수수료</th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_room">호수</th>
                        <th data-col="contract_day">계약일</th>
                        <th data-col="costaff_name_1">담당자1</th>
                        <th data-col="costaff_name_2">담당자2</th>
                        <th data-col="costaff_name_3">담당자3</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($resideCompanies)): ?>
                    <?php foreach ($resideCompanies as $company): ?>
                    <tr>
                        <td data-col="column_setting"></td>
                        <td data-col="room_number"><?= esc($company['room_number'] ?? '-') ?></td>
                        <td data-col="room_type"><?= esc($company['room_type'] ?? '-') ?></td>
                        <td data-col="room_status">
                            <?php
                  $roomStatus = [
                    'F' => '입주중',
                    'E' => '공실',
                  ];
                  echo esc($roomStatus[$company['room_status']] ?? '-');
                ?>
                        </td>
                        <td data-col="company_name" class="company_name"><a
                                href="<?= site_url('company/reside-detail/' . $company['company_id']) ?>"><?= esc($company['company_name']) ?></a>
                        </td>
                        <td data-col="company_status">
                            <?php
                  $contractTypes = [
                    1 => '신규',
                    2 => '이전',
                    3 => '연장',
                    4 => '재계약',
                    5 => '종료',
                    6 => '미수',
                  ];
                  echo esc($contractTypes[$company['contract_type']] ?? '-');
                ?>
                        </td>
                        <td data-col="start_contract"><?= esc($company['start_contract']) ?></td>
                        <td data-col="end_contract"><?= esc($company['end_contract']) ?></td>
                        <td data-col="contract_type">
                            <?php
                    $contracttypes = [
                      1 => '정상',
                      2 => '이전',
                      3 => '연장',
                      4 => '재계약',
                      5 => '종료',
                      6 => '미수'
                    ];
                    echo esc($contracttypes[$company['contract_type']] ?? '-');
                  ?>
                        </td>
                        <td data-col="company_number"><?= esc($company['company_number']) ?></td>
                        <td data-col="company_type">
                            <?php
                    $companyTypes = [
                      'P' => '개인사업자',
                      'C' => '법인사업자',
                      'E' => '기타'
                    ];
                    echo esc($companyTypes[$company['company_type']] ?? '-');
                  ?>
                        </td>
                        <td data-col="payment_day"><?= esc($company['payment_day']) ?></td>
                        <td data-col="contract_money"><?= number_format($company['contract_money'] ?? 0) ?></td>
                        <td data-col="payment_method">
                            <?php
                    $paymentMethod = [
                      'A' => '자동이체',
                      'C' => '카드',
                      'B' => '계좌이체',
                      'V' => '방문카드',
                      'S' => '스마트스토어',
                      'J' => '자사몰'
                    ];
                    echo esc($paymentMethod[$company['payment_method']] ?? '-');
                  ?>
                        </td>
                        <td data-col="payment_receipt">
                            <?php
                    $paymentReceipt = [
                      1 => '미발행',
                      2 => '세금계산서발행',
                      3 => '현금영수증발행'
                    ];
                    echo esc($paymentReceipt[$company['payment_receipt']] ?? '-');
                  ?>
                        </td>
                        <td data-col="contract_month"><?= esc($company['contract_month']) ?></td>
                        <td data-col="company_item"><?= esc($company['company_item']) ?></td>
                        <td data-col="company_industry"><?= esc($company['company_industry']) ?></td>
                        <td data-col="company_businessnum"><?= esc($company['company_businessnum']) ?></td>
                        <td data-col="corporation_number"><?= esc($company['corporation_number']) ?></td>
                        <td data-col="ceo_name"><?= esc($company['ceo_name']) ?></td>
                        <td data-col="ceo_number"><?= esc($company['ceo_number']) ?></td>
                        <td data-col="company_address"><?= esc($company['company_address']) ?></td>
                        <td data-col="sales_type">
                            <?php
                    $salesTypes = [
                      'IP' => '외부로소개(개인)',
                      'IC' => '외부로소개(법인)',
                      'RP' => '외부소개(개인)',
                      'RC' => '외부소개(법인)',
                      'SF' => '자체',
                      'SE' => '부가서비스'
                    ];
                    echo esc($paymentReceipt[$company['sales_type']] ?? '-');
                  ?>
                        </td>
                        <td data-col="intro_money"><?= esc($company['intro_money']) ?></td>
                        <?php
                            $memo = trim($company['memo'] ?? '');
                            $hasMemo = $memo !== '';
                            ?>

                        <td <?= $hasMemo ? 'class="open-memo-cell"' : '' ?> data-id="<?= $company['company_id'] ?>"
                            data-memo="<?= esc($company['memo'] ?? '') ?>" data-col="memo">
                            <?= esc($hasMemo ? mb_strimwidth($memo, 0, 16, '...') : '-') ?>
                        </td>
                        <td data-col="company_room"><?= esc($company['company_room']) ?></td>
                        <td data-col="contract_day"><?= esc($company['contract_day']) ?></td>
                        <td><?= esc($company['costaff_name_1']) ?></td>
                        <td><?= esc($company['costaff_name_2']) ?></td>
                        <td><?= esc($company['costaff_name_3']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="18">검색 결과가 없습니다.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="dataTables_paginate paging_simple_numbers">
                <?= $pager->links('default', 'pagenation') ?>
            </div>
        </div>
    </div>
</div>

<div id="modalContainer"></div>

<?= $this->include('modal/room_setting'); ?>
<?= $this->include('modal/reside_excel_upload'); ?>
<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/reside_company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_company_column_setting.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_room_setting.js'); ?>"></script>
<script src="<?= base_url('js/company/company_reside.js'); ?>"></script>
<script src="<?= base_url('js/company/excel_reside_upload.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>

<?= $this->endSection(); ?>