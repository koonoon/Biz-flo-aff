<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content'); ?>
<?php helper('company'); ?>
<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">공급가액 명세서</h4>
    </div>
    <input type="hidden" id="csrfTokenField" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
    <div id="searchFilterArea" class="mg-t-20">
        <form id="virtualSearchForm" method="get" action="<?= site_url('ops/reside') ?>">
            <!-- 검색박스 줄 -->
            <div class="form-group">
                <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom">
                    <button type="submit" class="btn btn-primary vir_search" id="btnSearchCompany">검색</button>
                    <div class="d-flex ml-auto gap-2 edit-top">
                        <button type="button" class="btn btn-success btn-sm reside_excel">+ 엑셀 다운로드</button>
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
                        <th data-col="floor_no">층</th>
                        <th data-col="company_room">호</th>
                        <th data-col="room_area">면적(㎡)</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="ceo_name">대표자명</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="resident_number">주민등록번호</th>
                        <th data-col="start_contract">계약 시작일</th>
                        <th data-col="end_contract">계약 종료일</th>
                        <th data-col="contract_month">기간(월)</th>
                        <th data-col="contract_money">총 임대료</th>
                        <th>월 임대료</th>
                        <th data-col="security_deposit">보증금</th>
                        <th data-col="maintenance_fee">관리비</th>
                        <th>세금계산서</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="18">검색 결과가 없습니다.</td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>

<script src="<?= base_url('js/company/company_search.js'); ?>"></script>


<?= $this->endSection(); ?>