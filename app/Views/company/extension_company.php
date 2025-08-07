<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>


<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">연장 업체 관리</h4>
    </div>
    <!-- 🔍 ① 검색 필터 영역 -->
    <!-- 🔍 검색 + 연장 기준 설정 박스 -->
    <div class="card border rounded p-3 mb-3 bg-white shadow-bottom">
        <div class="tx-gray-800 tx-bold">업체 유형</div>
        <div class="d-flex justify-content-between flex-wrap align-items-start gap-3">

            <!-- ✅ 왼쪽: 검색 필터 -->
            <form method="get" action="<?= site_url('extension') ?>"
                class="d-flex align-items-center flex-wrap gap-2 mb-2 mb-lg-0" id="extensionSearchForm">
                <meta name="csrf-token" content="<?= csrf_hash() ?>">
                <meta name="csrf-header" content="<?= csrf_header() ?>">
                <input type="hidden" name="period" value="<?= esc($period ?? 'week1') ?>">
                <input type="hidden" name="extend_months" value="<?= esc($filters['extend_months'] ?? 1) ?>">

                <select name="company_occupancy" class="form-control wd-150">
                    <option value="">전체</option>
                    <option value="Y" <?= esc($filters['company_occupancy'] ?? '') === 'Y' ? 'selected' : '' ?>>상주
                    </option>
                    <option value="N" <?= esc($filters['company_occupancy'] ?? '') === 'N' ? 'selected' : '' ?>>비상주
                    </option>
                </select>

                <select id="searchTypeSelect" name="search_type" class="form-control wd-150">
                    <option value="name_all" <?= ($search_type ?? '') === 'name_all' ? 'selected' : '' ?>>이름
                    </option>
                    <option value="company_name" <?= ($search_type ?? '') === 'company_name' ? 'selected' : '' ?>>
                        사업자명</option>
                    <option value="company_room" <?= ($search_type ?? '') === 'company_room' ? 'selected' : '' ?>>
                        호수</option>
                </select>

                <input type="text" id="keywordInput" name="keyword" class="form-control wd-200"
                    value="<?= esc($filters['keyword'] ?? '') ?>" placeholder="이름을 입력해주세요.">
                <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                <button type="submit" class="btn btn-primary vir_search">검색</button>
                <a href="<?= site_url('extension') ?>" class="btn btn-secondary">초기화</a>
            </form>

            <!-- ✅ 오른쪽: 연장 기준 설정 -->
            <div class="d-flex flex-column">
                <div class="tx-bold mb-1">연장 대상 기준일 설정 <small class="tx-gray-600">(계약 만료 N개월 전)</small></div>
                <div class="d-flex align-items-center gap-2">
                    <input type="number" min="0" class="form-control form-control-sm wd-60" id="extendMonth"
                        value="<?= esc($filters['extend_months'] ?? 1) ?>">
                    <span class="ml-2">개월 전</span>
                    <button class="btn btn-success btn-sm ml-2" id="btnSaveExtendMonth">설정 저장</button>
                </div>
            </div>
        </div>
    </div>


    <!-- 탭 필터 -->
    <ul class="nav nav-line flex-nowrap mg-b-20 weekfilter">
        <?php for ($i = 1; $i <= $totalWeeks; $i++): ?>
        <?php
            $key = 'week' . $i;
            $active = ($period ?? 'week1') === $key ? 'active' : '';
            $url = site_url("extension?period={$key}&extend_months=" . ($filters['extend_months'] ?? 1));
            ?>
        <li class="nav-item"><a href="<?= $url ?>" class="nav-link custom-nav-link <?= $active ?>"><?= $i ?>주 후 만료</a>
        </li>
        <?php endfor; ?>
    </ul>

    <div class="br-section-wrapper shadow-bottom">
        <!-- 테이블 -->
        <div class="table-responsive">
            <table id="extensionTable" class="table table-hover table-bordered mg-b-0 vir-table">
                <thead class="custom-bg-gray">
                    <tr>

                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm columnicon" data-toggle="modal"
                                data-target="#columnSettingsModalExtension">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_room">호수</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="company_occupancy">업체 유형</th>
                        <th data-col="end_contract">계약 만료일</th>
                        <th data-col="contract_month">계약 기간(월)</th>
                        <th data-col="contact_money">결제 금액</th>
                        <th data-col="ceo_name">대표자</th>
                        <th data-col="ceo_number">대표자 연락처</th>

                        <th data-col="room_number">룸 번호</th>
                        <th data-col="room_type">룸 타입</th>
                        <th data-col="room_status">룸 상태</th>
                        <th data-col="contract_type">계약상태</th>
                        <th data-col="start_contract">계약 시작일</th>
                        <th data-col="company_type">사업자 유형</th>
                        <th data-col="payment_day">결제일</th>
                        <th data-col="payment_method">결제수단</th>
                        <th data-col="payment_receipt">계산서발행</th>
                        <th data-col="company_item">업종</th>
                        <th data-col="company_industry">업태</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="corporation_number">법인등록번호</th>
                        <th data-col="company_address">신규계약주소</th>
                        <th data-col="sales_type">매출구분</th>
                        <th data-col="intro_money">중개수수료</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($companies)): ?>
                    <?php foreach ($companies as $company): ?>
                    <tr>
                        <td class="text-center"></td>
                        <?php
                                $company['company_id'] = $company['id'];
                                $memo = trim($company['memo'] ?? '');
                                $hasMemo = $memo !== '';
                                ?>

                        <td <?= $hasMemo ? 'class="open-memo-cell"' : '' ?> data-id="<?= $company['company_id'] ?>"
                            data-memo="<?= esc($company['memo'] ?? '') ?>" data-col="memo">
                            <?= esc($hasMemo ? mb_strimwidth($memo, 0, 16, '...') : '-') ?>
                        </td>
                        <td data-col="company_room"><?= esc($company['company_room'] ?? '-') ?></td>
                        <td data-col="company_name" class="company_name">
                            <?php
                                    $occupancy = $company['company_occupancy'] ?? '';
                                    $companyId = $company['id'];
                                    $companyName = esc($company['company_name'] ?? '-');
                                    $detailUrl = ($occupancy === 'Y')
                                        ? site_url("company/reside-detail/{$companyId}")
                                        : site_url("company/detail/{$companyId}");
                                    ?>
                            <a href="<?= $detailUrl ?>">
                                <?= $companyName ?>
                            </a>
                        </td>
                        <td data-col="company_occupancy">
                            <?php
                                    $typeLabel = ($company['company_occupancy'] ?? '') === 'Y' ? '상주' : '비상주';
                                    $badge = ($typeLabel === '상주') ? 'badge-outline-primary statusbadge inr' : 'badge-success statusbadge outr';
                                    ?>
                            <span class="badge <?= $badge ?>"><?= $typeLabel ?></span>
                        </td>
                        <td data-col="end_contract"><?= esc($company['end_contract'] ?? '-') ?></td>
                        <td data-col="contract_month"><?= esc($company['contract_month'] ?? '-') ?></td>
                        <td data-col="contract_money"><?= number_format($company['contract_money'] ?? 0) ?></td>
                        <td data-col="ceo_name"><?= esc($company['ceo_name'] ?? '-') ?></td>
                        <td data-col="ceo_number"><?= esc($company['ceo_number'] ?? '-') ?></td>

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
                        <td data-col="start_contract"><?= esc($company['start_contract'] ?? '-') ?></td>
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
                        <td data-col="payment_day"><?= esc($company['payment_day'] ?? '-') ?></td>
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
                        <td data-col="company_item"><?= esc($company['company_item'] ?? '-') ?></td>
                        <td data-col="company_industry"><?= esc($company['company_industry'] ?? '-') ?></td>
                        <td data-col="company_businessnum"><?= esc($company['company_businessnum'] ?? '-') ?></td>
                        <td data-col="corporation_number"><?= esc($company['corporation_number'] ?? '-') ?></td>
                        <td data-col="company_address"><?= esc($company['company_address'] ?? '-') ?></td>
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
                        <td data-col="intro_money"><?= esc($company['intro_money'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="18" class="text-center">검색 결과가 없습니다.</td>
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

<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/extension_company.js'); ?>"></script>
<script src="<?= base_url('js/company/extension_company_column.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>

<?= $this->endSection(); ?>