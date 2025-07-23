<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>

<div class="br-pagebody pd-x-20 pd-sm-x-30" data-save-result="<?= session('save_result') ?>">
  <form method="post" action="<?= site_url('company/update/' . $company['id']) ?>">
    <?= csrf_field() ?>
    <div class="br-section-wrapper">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <?php
                $statusOptions = [
                '1' => ['label' => '정상'],
                '2' => ['label' => '종료'],
                '3' => ['label' => '연장대상'],
                '4' => ['label' => '미수업체'],
                ];
                $currentStatus = $company['company_status'] ?? '1';
            ?>
          <h5 class="tx-bold">
            <?= esc($company['company_name']) ?>
            <!-- 상태 드롭다운 -->
            <div class="dropdown">
                <select name="company_status" class="form-control" id="companyStatusSelect">
                <?php foreach ($statusOptions as $key => $info): ?>
                    <option value="<?= $key ?>" <?= $currentStatus == $key ? 'selected' : '' ?>>
                    <?= esc($info['label']) ?>
                    </option>
                <?php endforeach; ?>
                </select>
            </div>
          </h5>
          <p class="mg-b-0 tx-gray-600">
            고유번호: <?= esc($company['company_number']) ?> |
            <input type="text" name="company_room" class="form-control d-inline-block wd-100" value="<?= esc($company['company_room']) ?>">
          </p>
          <p class="mg-b-0">최신 계약 기간: <?= esc($contract['start_contract']) ?> ~ <?= esc($contract['end_contract']) ?>
            <span class="tx-danger">D-<?= (new DateTime())->diff(new DateTime($contract['end_contract']))->days ?></span>
          </p>
        </div>
        <div>
          <a href="#" class="btn btn-secondary" id="btnCancel" data-redirect="<?= site_url('company/detail/' . $company['id']) ?>">취소</a>
          <button type="submit" class="btn btn-primary">저장</button>
        </div>
      </div>

      <div class="row row-sm mb-4">
        <!-- 업체 정보 -->
        <div class="col-sm-4">
          <div class="card pd-20">
            <h6 class="tx-bold mb-3">업체 정보</h6>
            <div class="form-group">
              <label>사업자 유형</label>
              <select name="company_type" class="form-control">
                <option value="C" <?= $company['company_type'] === 'C' ? 'selected' : '' ?>>법인사업자</option>
                <option value="P" <?= $company['company_type'] === 'P' ? 'selected' : '' ?>>개인사업자</option>
              </select>
            </div>
            <input type="text" name="company_businessnum" class="form-control mb-2" placeholder="사업자등록번호" value="<?= esc($company['company_businessnum']) ?>">
            <input type="text" name="corporation_number" class="form-control mb-2" placeholder="법인등록번호" value="<?= esc($company['corporation_number']) ?>">
            <input type="text" name="ceo_name" class="form-control mb-2" placeholder="대표자명" value="<?= esc($company['ceo_name']) ?>">
            <input type="text" name="ceo_number" class="form-control mb-2" placeholder="대표자 연락처" value="<?= esc($company['ceo_number']) ?>">
            <input type="text" name="company_item" class="form-control mb-2" placeholder="업종" value="<?= esc($company['company_item']) ?>">
            <input type="text" name="company_industry" class="form-control mb-2" placeholder="업태" value="<?= esc($company['company_industry']) ?>">
            <input type="text" name="resident_number" class="form-control mb-2" placeholder="주민등록번호" value="<?= esc($company['resident_number']) ?>">
          </div>
        </div>

        <!-- 담당자 정보 -->
        <div class="col-sm-4">
          <div class="card pd-20">
            <h6 class="tx-bold mb-3">담당자 정보</h6>
            <div id="managerArea">
              <?php if (!empty($staffs)): ?>
                <?php foreach ($staffs as $i => $staff): ?>
                  <div class="manager-item mb-3">
                    <input type="text" name="costaff_name_<?= $i ?>" class="form-control mb-1" value="<?= esc($staff['costaff_name']) ?>" placeholder="담당자명">
                    <input type="email" name="costaff_email_<?= $i ?>" class="form-control mb-1" value="<?= esc($staff['costaff_email']) ?>" placeholder="이메일">
                    <input type="text" name="costaff_mobile_<?= $i ?>" class="form-control mb-1" value="<?= esc($staff['costaff_mobile']) ?>" placeholder="휴대폰">
                    <span class="tx-danger tx-13 remove-manager" role="button">담당자 삭제</span>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p>담당자 정보 없음</p>
              <?php endif; ?>
            </div>
            <span class="tx-primary tx-bold add-manager" role="button">담당자 추가하기 +</span>
          </div>
        </div>

        <!-- 메모 -->
        <div class="col-sm-4">
          <div class="card pd-20">
            <h6 class="tx-bold mb-3">메모</h6>
            <textarea name="memo" rows="8" class="form-control"><?= esc($company['memo']) ?></textarea>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>


<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_update.js'); ?>"></script>


<?= $this->endSection(); ?>