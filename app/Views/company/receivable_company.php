<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content') ?>

<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">미수 업체 관리</h4>
    </div>
    <div id="searchFilterArea" class="mg-t-20">
        <form id="virtualSearchForm" method="get" action="<?= site_url('company/receivable') ?>">
            <!-- ✅ 검색박스 줄 -->
            <div class="form-group">
                <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom">
                    <select id="searchTypeSelect" name="search_type" class="form-control wd-150 ht-40">
                        <option value="name_all" <?= ($search_type ?? '') === 'name_all' ? 'selected' : '' ?>>이름
                        </option>
                        <option value="company_name" <?= ($search_type ?? '') === 'company_name' ? 'selected' : '' ?>>
                            사업자명</option>
                        <option value="company_room" <?= ($search_type ?? '') === 'company_room' ? 'selected' : '' ?>>
                            호수</option>
                    </select>

                    <input type="text" id="keywordInput" class="vir_keyword" name="keyword"
                        class="form-control mg-l-10 ht-40" placeholder="사업자명을 입력해주세요."
                        value="<?= esc($keyword ?? '') ?>">
                    <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                    <button type="submit" class="btn btn-primary vir_search">검색</button>
                    <a href="<?= site_url('company/receivable') ?>" class="btn btn-secondary mg-r-5"
                        id="btnResetFilters">초기화</a>
                </div>
            </div>
        </form>
    </div>
    <div class="br-section-wrapper shadow-bottom">
        <div class="table-responsive">
            <table id="Receivabletable" class="table table-hover table-bordered mg-b-0 vir-table">
                <thead class="custom-bg-gray">
                    <tr>

                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm" data-toggle="modal"
                                data-target="#columnSettingsModalReceivable">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_room">호수</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="company_occupancy">업체 유형</th>
                        <th data-col="end_contract">계약 만료일</th>
                        <th data-col="receivable_date">미수 업체 등록일</th>
                        <th data-col="contract_month">계약 기간(월)</th>
                        <th data-col="contract_money">결제 금액</th>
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
                        <?php foreach ($companies as $row): ?>
                            <tr>
                                <td class="text-center"></td>
                                <?php
                                $memo = trim($row['memo'] ?? '');
                                $hasMemo = $memo !== '';
                                ?>

                                <td <?= $hasMemo ? 'class="open-memo-cell"' : '' ?> data-id="<?= $row['company_id'] ?>"
                                    data-memo="<?= esc($row['memo'] ?? '') ?>" data-col="memo">
                                    <?= esc($hasMemo ? mb_strimwidth($memo, 0, 16, '...') : '-') ?>
                                </td>
                                <td data-col="company_room"><?= esc($row['company_room'] ?? '-') ?></td>
                                <td data-col="company_name" class="company_name">
                                    <?php
                                    $occupancy = $row['company_occupancy'] ?? '';
                                    $companyId = $row['company_id'];
                                    $companyName = esc($row['company_name'] ?? '-');
                                    $detailUrl = ($occupancy === 'Y')
                                        ? site_url("company/reside-detail/{$companyId}")
                                        : site_url("company/detail/{$companyId}");
                                    ?>
                                    <a href="<?= $detailUrl ?>" class="d-block">
                                        <?= $companyName ?>
                                    </a>
                                </td>
                                <td data-col="company_occupancy">
                                    <?php
                                    $typeLabel = ($row['company_occupancy'] ?? '') === 'Y' ? '상주' : '비상주';
                                    $badge = ($typeLabel === '상주') ? 'badge-outline-primary statusbadge inr' : 'badge-success statusbadge outr';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $typeLabel ?></span>
                                </td>
                                <td data-col="end_contract"><?= esc($row['end_contract'] ?? '-') ?></td>
                                <td data-col="receivable_date"><?= esc($row['receivable_date'] ?? '-') ?></td>
                                <td data-col="contract_month"><?= esc($row['contract_month'] ?? '-') ?></td>
                                <td data-col="contract_money"><?= number_format($row['contract_money'] ?? 0) ?></td>
                                <td data-col="ceo_name"><?= esc($row['ceo_name'] ?? '-') ?></td>
                                <td data-col="ceo_number">
                                    <?php
                                    $rawPhone = $row['ceo_number'] ?? '';
                                    if (preg_match('/^01[016789][0-9]{3,4}[0-9]{4}$/', $rawPhone)) {
                                        // 번호 형식이 맞으면 하이픈 추가
                                        echo esc(preg_replace('/^(\d{3})(\d{3,4})(\d{4})$/', '$1-$2-$3', $rawPhone));
                                    } else {
                                        // 없거나 잘못된 형식이면 '-'
                                        echo '-';
                                    }
                                    ?>
                                </td>

                                <td data-col="room_number"><?= esc($row['room_number'] ?? '-') ?></td>
                                <td data-col="room_type"><?= esc($row['room_type'] ?? '-') ?></td>
                                <td data-col="room_status">
                                    <?php
                                    $roomStatus = [
                                        'F' => '입주중',
                                        'E' => '공실',
                                    ];
                                    echo esc($roomStatus[$row['room_status']] ?? '-');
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
                                    echo esc($contracttypes[$row['contract_type']] ?? '-');
                                    ?>
                                </td>
                                <td data-col="start_contract"><?= esc($row['start_contract'] ?? '-') ?></td>
                                <td data-col="company_type">
                                    <?php
                                    $companyTypes = [
                                        'P' => '개인사업자',
                                        'C' => '법인사업자',
                                        'E' => '기타'
                                    ];
                                    echo esc($companyTypes[$row['company_type']] ?? '-');
                                    ?>
                                </td>
                                <td data-col="payment_day"><?= esc($row['payment_day'] ?? '-') ?></td>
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
                                    echo esc($paymentMethod[$row['payment_method']] ?? '-');
                                    ?>
                                </td>
                                <td data-col="payment_receipt">
                                    <?php
                                    $paymentReceipt = [
                                        1 => '미발행',
                                        2 => '세금계산서발행',
                                        3 => '현금영수증발행'
                                    ];
                                    echo esc($paymentReceipt[$row['payment_receipt']] ?? '-');
                                    ?>
                                </td>
                                <td data-col="company_item"><?= esc($row['company_item'] ?? '-') ?></td>
                                <td data-col="company_industry"><?= esc($row['company_industry'] ?? '-') ?></td>
                                <td data-col="company_businessnum"><?= esc($row['company_businessnum'] ?? '-') ?></td>
                                <td data-col="corporation_number"><?= esc($row['corporation_number'] ?? '-') ?></td>
                                <td data-col="company_address"><?= esc($row['company_address'] ?? '-') ?></td>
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
                                    echo esc($paymentReceipt[$row['sales_type']] ?? '-');
                                    ?>
                                </td>
                                <td data-col="intro_money"><?= esc($row['intro_money'] ?? '-') ?></td>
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
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/receivable_column_setting.js'); ?>"></script>

<?= $this->endSection(); ?>