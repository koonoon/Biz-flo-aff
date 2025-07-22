<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content'); ?>

<div class="br-section-wrapper">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">검색 및 필터</h6>
    <button type="button" class="btn btn-light btn-sm" id="toggleSearchFilter">
      <i class="fa fa-chevron-up"></i>
    </button>
  </div>

  <div id="searchFilterArea" class="mg-t-20">
  <form method="get" action="#">

    <!-- ✅ 검색박스 줄 -->
    <div class="form-group">
      <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10">
        <select name="search_type" class="form-control wd-150 ht-40">
          <option value="">이름</option>
          <option value="">사업자명</option>
          <option value="">룸호수</option>
        </select>

        <input type="text" name="keyword" class="form-control mg-l-10 ht-40" placeholder="사업자명을 입력해주세요.">

        <button type="button" class="btn btn-light ht-40 d-flex align-items-center justify-content-center mg-l-10 px-3" id="clearKeyword">
          <i class="fa fa-times tx-16"></i>
        </button>
      </div>
    </div>

    <!-- ✅ 필터 첫째 줄 -->
    <div class="row row-sm">
      <div class="col-md-3 mg-b-10">
        <label>사업자 유형</label>
        <select class="form-control searchtop" name="company_type">
          <option value="">전체</option>
          <option value="">개인사업자</option>
          <option value="">법인사업자</option>
          <option value="">프리랜서</option>
          <option value="">기타</option>
        </select>
      </div>
      <div class="col-md-3 mg-b-10">
        <label>최신 계약 상태</label>
        <select class="form-control searchtop" name="contract_status">
          <option value="">전체</option>
          <option value="">신규</option>
          <option value="">이전</option>
          <option value="">연장</option>
          <option value="">재계약</option>
        </select>
      </div>
      <div class="col-md-3 mg-b-10">
        <label>매출구분</label>
        <select class="form-control searchtop" name="sales_type">
          <option value="">전체</option>
          <option value="">외부로소개(개인)</option>
          <option value="">외부로소개(법인)</option>
          <option value="">외부소개(개인)</option>
          <option value="">외부소개(법인)</option>
          <option value="">자체</option>
          <option value="">부가서비스</option>
        </select>
      </div>
      <div class="col-md-3 mg-b-10">
        <label>계산서/현금영수증 발행</label>
        <select class="form-control searchtop" name="receipt_type">
          <option value="">전체</option>
          <option value="">세금계산서발행</option>
          <option value="">현금영수증발행</option>
          <option value="">미발행</option>
        </select>
      </div>
    </div>

    <!-- ✅ 필터 둘째 줄 -->
    <div class="row row-sm align-items-end">
      <div class="col-md-2 mg-b-10">
        <select class="form-control searchtop" name="date_filter_type">
          <option value="">계약만료일</option>
          <option value="">계약일</option>
          <option value="">계약시작일</option>
        </select>
      </div>
      <div class="col-md-2 mg-b-10">
        <input type="date" name="date_start" class="form-control searchtop">
      </div>
      <div class="col-md-1 tx-center mg-b-10 searchwave">~</div>
      <div class="col-md-2 mg-b-10">
        <input type="date" name="date_end" class="form-control searchtop">
      </div>
      <div class="col-md-3 mg-b-10 searchtype">
        <label>결제 수단</label>
        <select class="form-control searchtop" name="payment_method">
          <option value="">전체</option>
          <option value="">자동이체</option>
          <option value="">카드</option>
          <option value="">계좌이체</option>
          <option value="">방문카드</option>
          <option value="">스마트스토어</option>
          <option value="">자사몰</option>
        </select>
      </div>
      <div class="col-md-3 mg-b-10 searchstatus">
        <label>업체 상태</label>
        <select class="form-control" name="company_status">
          <option value="">전체</option>
          <option value="">정상</option>
          <option value="">연장대상</option>
          <option value="">미수업체</option>
        </select>
      </div>    
    </div>

        <div class="col-md-1 d-flex justify-content-end mg-b-10 searchbtn">
            <button type="reset" class="btn btn-secondary mg-r-5">초기화</button>
            <button type="submit" class="btn btn-primary">적용</button>
        </div>
  </form>
</div>

<div class="br-section-wrapper">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#columnSettingsModal"><i class="icon ion-gear-a"></i> 컬럼 설정</button>

    <div>
      <button class="btn btn-success btn-sm">+ 엑셀 대량 등록</button>
      <button type="button" class="btn btn-primary btn-sm" id="btnOpenRegisterModal" data-url="<?= site_url('company/register-modal') ?>">+ 비상주 업체 신규 등록</button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover tx-center">
      <thead class="bg-gray-100">
        <tr>
          <th data-col="company_room">호수</th>
          <th data-col="company_name">사업자명</th>
          <th data-col="contract_type">계약상태</th>
          <th data-col="start_contract">계약 시작일</th>
          <th data-col="end_contract">계약 만료일</th>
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
          <th data-col="detail">상세보기</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($companies)): ?>
          <?php foreach ($companies as $company): ?>
            <tr>
              <td data-col="company_room"><?= esc($company['company_room']) ?></td>
              <td data-col="company_name"><?= esc($company['company_name']) ?></td>
              <td data-col="contract_type">
                <?php
                    $contractTypes = [
                      1 => '신규',
                      2 => '이전',
                      3 => '연장',
                      4 => '재계약'
                    ];
                    echo esc($contractTypes[$company['contract_type']] ?? '-');
                  ?>
                </td>
              <td data-col="start_contract"><?= esc($company['start_contract']) ?></td>  
              <td data-col="end_contract"><?= esc($company['end_contract']) ?></td>
              <td data-col="company_status"> 
                <?php
                    $companystauts = [
                      1 => '정상',
                      2 => '종료',
                      3 => '연장대상',
                      4 => '미수업체'
                    ];
                    echo esc($companystauts[$company['company_status']] ?? '-');
                  ?>
              </td>
              <td data-col="company_number"><?= esc($company['company_number']) ?></td>
              <td data-col="company_type">
                <?php
                    $companyTypes = [
                      'P' => '개인사업자',
                      'C' => '법인사업자',
                      'F' => '프리랜서',
                      'E' => '기타'
                    ];
                    echo esc($companyTypes[$company['company_type']] ?? '-');
                  ?>
              </td>
              <td data-col="payment_day"><?= esc($company['payment_day']) ?></td>
              <td data-col="contract_money"><?= esc($company['contract_money']) ?></td>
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
              <td data-col="detail">
                <a href="#" class="btn btn-info btn-sm">상세보기</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7">검색 결과가 없습니다.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="d-flex justify-content-center mt-3">
    <ul class="pagination pagination-sm mg-b-0">
      <li class="page-item disabled"><a class="page-link" href="#">◀</a></li>
      <li class="page-item active"><a class="page-link" href="#">1</a></li>
      <li class="page-item"><a class="page-link" href="#">2</a></li>
      <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
      <li class="page-item"><a class="page-link" href="#">10</a></li>
      <li class="page-item"><a class="page-link" href="#">▶</a></li>
    </ul>
  </div>
</div>

<div id="modalContainer"></div>

<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/company_input.js'); ?>"></script>
<script src="<?= base_url('js/company/contract_day.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/company_staff.js'); ?>"></script>
<script src="<?= base_url('js/company/company_column_setting.js'); ?>"></script>


<?= $this->endSection(); ?>
