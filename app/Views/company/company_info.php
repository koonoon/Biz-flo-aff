<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>

<div class="br-pagebody pd-x-20 pd-sm-x-30" data-save-result="<?= session('save_result') ?>">
  <div class="br-section-wrapper">
    <!-- 1. 상단 요약 정보 -->
    <div class="d-flex justify-content-between align-items-start mb-4">
      <div>
        <?php
            $statusLabels = [
            '1' => '정상',
            '2' => '종료',
            '3' => '연장대상',
            '4' => '미수업체',
            ];
        ?>
        <div class="companytop"><h5 class="tx-bold"><?= esc($company['company_name']) ?></h5> <label class="btn btn-oblong btn-primary btn-block mg-b-10 statuslabel"><?= esc($statusLabels[$company['company_status']] ?? '-') ?></label></div>
        <p class="mg-b-0 tx-gray-600">고유번호: <?= esc($company['company_id']) ?> | 호수: <?= esc($company['company_room']) ?></p>
        <p class="mg-b-0">최신 계약 기간: <?= esc($company['start_contract']) ?> ~ <?= esc($company['end_contract']) ?> 
          <span class="tx-danger">(D-<?= (new DateTime())->diff(new DateTime($company['end_contract']))->days ?>)</span>
        </p>
      </div>
      <div>
        <a href="<?= site_url('company/virtual') ?>" class="btn btn-secondary btn-sm">목록 보기</a>
        <a href="<?= site_url('company/edit/' . $company['company_id']) ?>" class="btn btn-warning btn-sm">정보 수정</a>
        <button class="btn btn-success btn-sm" id="btnExtendContract">+ 계약 연장</button>
      </div>
    </div>

    <!-- 2. 상세 정보 섹션 -->
    <div class="row row-sm mb-4">
      <!-- 업체 정보 -->
      <div class="col-sm-4">
        <div class="card pd-20">
          <h6 class="tx-bold mb-3">업체 정보</h6>
          <p>사업자명: <?= esc($company['company_name']) ?></p>
          <p>사업자 유형: <?= $company['company_type'] === 'C' ? '법인사업자' : '개인사업자' ?></p>
          <p>사업자등록번호: <?= esc($company['company_businessnum']) ?: '-' ?></p>
          <p>법인등록번호: <?= esc($company['corporation_number']) ?></p>
          <p>대표자명: <?= esc($company['ceo_name']) ?></p>
          <p>대표자 연락처: <?= esc($company['ceo_number']) ?></p>
          <p>업종: <?= esc($company['company_item']) ?></p>
          <p>업태: <?= esc($company['company_industry']) ?></p>
          <p>주민등록번호: <?= esc($company['resident_number']) ?: '-' ?></p>
        </div>
      </div>

      <!-- 담당자 정보 -->
      <div class="col-sm-4">
        <div class="card pd-20">
          <h6 class="tx-bold mb-3">담당자 정보</h6>
          <?php if (!empty($company['costaff_names'])): ?>
            <?php foreach (explode(',', $company['costaff_names']) as $name): ?>
              <p><?= trim($name) ?>
                <br>
                (<?= esc($company['costaff_email']) ?>,<?= esc($company['costaff_mobile']) ?>)
                </p>
            <?php endforeach; ?>
          <?php else: ?>
            <p>-</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- 메모 -->
      <div class="col-sm-4">
        <div class="card pd-20">
          <h6 class="tx-bold mb-3">메모</h6>
          <p><?= nl2br(esc($company['memo'])) ?: '-' ?></p>
        </div>
      </div>
    </div>

    <!-- 3. 계약 목록 (단건 또는 반복문 가능) -->
    <div class="table-responsive">
      <table class="table table-bordered mg-b-0">
        <thead class="thead-colored bg-gray-200">
          <tr>
            <th>계약 ID</th>
            <th>계약 상태</th>
            <th>계약일</th>
            <th>계약 시작일</th>
            <th>계약 만료일</th>
            <th>계약 기간(일)</th>
            <th>결제금액</th>
            <th>결제수단</th>
            <th>계산서/수중 발행</th>
            <th>결제일</th>
            <th>매출구분</th>
            <th>중개수수료</th>
            <th>제휴지점</th>
            <th>계약서</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><a href="#" class="open-edit-contract" data-contract-id="<?= esc($company['contract_id']) ?>"><?= esc($company['contract_id']) ?></a></td>
            <td><?= esc($company['contract_type']) === '신규' ? '신규' : esc($company['contract_type']) ?></td>
            <td><?= esc($company['contract_day']) ?></td>
            <td><?= esc($company['start_contract']) ?></td>
            <td><?= esc($company['end_contract']) ?></td>
            <td>
              <?= 
                (new DateTime($company['start_contract']))
                ->diff(new DateTime($company['end_contract']))
                ->days
              ?>
            </td>
            <td><?= number_format($company['contract_money']) ?> 원</td>
            <td><?= esc($company['payment_method']) ?></td>
            <td><?= esc($company['payment_receipt']) === '세금계산서발행' ? '세금계산서발행' : '-' ?></td>
            <td>매월 1일</td>
            <td><?= esc($company['sales_type']) ?></td>
            <td><?= number_format($company['intro_money']) ?></td>
            <td><?= esc($company['coalition_company']) ?></td>
            <td><a href="#" class="btn btn-sm btn-outline-secondary">계약서 다운로드</a></td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</div>
<?= $this->include('company/modal_edit_contract'); ?>
<?= $this->include('company/modal_register_contract'); ?>
<?= $this->endSection(); ?>


<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_detail.js'); ?>"></script>
<script src="<?= base_url('js/company/contract_detail.js'); ?>"></script>
<script src="<?= base_url('js/company/contract_input.js'); ?>"></script>

<?= $this->endSection(); ?>