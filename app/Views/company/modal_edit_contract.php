<!-- 계약 정보 수정 모달 -->
<div class="modal fade" id="modalEditContract" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content bd-0 tx-14">
      <div class="modal-header pd-x-20">
        <h6 class="tx-16 mg-b-0 tx-bold">계약 정보 수정</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body pd-20">
        <form id="formEditContract" method="post" enctype="multipart/form-data" data-contract-id="<?= $company['contract_id'] ?>" data-company-id="<?= $company['company_id'] ?>">
        <?= csrf_field() ?>
          <p class="tx-bold mb-3">
            <a href="#" id="contractCompanyName" class="tx-primary"><?= esc($company['company_name']) ?></a>
            <span id="contractInfoText">
              (<?= esc($company['contract_id']) ?>)
            </span> 에 대한 계약 정보를 수정합니다.
          </p>

          <div class="row row-sm">
            <div class="col-md-6">
              <div class="form-group">
                <label>계약 상태 <span class="tx-danger">*</span></label>
                <select class="form-control" name="contract_type" required>
                    <option value="1" <?= ($company['contract_type'] ?? '') == '1' ? 'selected' : '' ?>>신규</option>
                    <option value="2" <?= ($company['contract_type'] ?? '') == '2' ? 'selected' : '' ?>>이전</option>
                    <option value="3" <?= ($company['contract_type'] ?? '') == '3' ? 'selected' : '' ?>>연장</option>
                    <option value="4" <?= ($company['contract_type'] ?? '') == '4' ? 'selected' : '' ?>>재계약</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>계약일 <span class="tx-danger">*</span></label>
                <input type="date" name="contract_day" class="form-control" value="<?= esc($company['contract_day'] ?? '') ?>" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약 시작일 <span class="tx-danger">*</span></label>
                <input type="date" name="start_contract" class="form-control" value="<?= esc($company['start_contract'] ?? '') ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>계약 만료일 <span class="tx-danger">*</span></label>
                <input type="date" name="end_contract" class="form-control" value="<?= esc($company['end_contract'] ?? '') ?>" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약 기간(월) <span class="tx-danger">*</span></label>
                <input type="number" name="contract_month" class="form-control" value="<?= esc($company['contract_month'] ?? 12) ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>결제금액 <span class="tx-danger">*</span></label>
                <input type="text" name="contract_money" class="form-control" value="<?= esc(number_format($company['contract_money'] ?? 0)) ?>" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>결제수단 <span class="tx-danger">*</span></label>
                <select name="payment_method" class="form-control" required>
                  <option value="A" <?= ($company['payment_method'] ?? '') === 'A' ? 'selected' : '' ?>>자동이체</option>
                  <option value="C" <?= ($company['payment_method'] ?? '') === 'C' ? 'selected' : '' ?>>카드</option>
                  <option value="B" <?= ($company['payment_method'] ?? '') === 'B' ? 'selected' : '' ?>>계좌이체</option>
                  <option value="V" <?= ($company['payment_method'] ?? '') === 'V' ? 'selected' : '' ?>>방문카드</option>
                  <option value="S" <?= ($company['payment_method'] ?? '') === 'S' ? 'selected' : '' ?>>스마트스토어</option>
                  <option value="J" <?= ($company['payment_method'] ?? '') === 'J' ? 'selected' : '' ?>>자사몰</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>결제일</label>
                <input type="text" name="payment_day" class="form-control" value="<?= esc($company['payment_day'] ?? '매월 1일') ?>">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계산서/현금영수증 발행</label>
                <select name="payment_receipt" class="form-control">
                  <option value="2" <?= ($company['payment_receipt'] ?? '') == '2' ? 'selected' : '' ?>>세금계산서발행</option>
                  <option value="3" <?= ($company['payment_receipt'] ?? '') == '3' ? 'selected' : '' ?>>현금영수증</option>
                  <option value="1" <?= ($company['payment_receipt'] ?? '') == '1' ? 'selected' : '' ?>>없음</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>계약서 (계약방식)</label>
                    <select name="document_type" class="form-control">
                    <option value="">선택</option>
                    <option value="E" <?= ($company['document_type'] ?? '') === 'E' ? 'selected' : '' ?>>전자계약</option>
                    <option value="P" <?= ($company['document_type'] ?? '') === 'P' ? 'selected' : '' ?>>서면계약</option>
                    <option value="N" <?= ($company['document_type'] ?? '') === 'N' ? 'selected' : '' ?>>미작성</option>
                    </select>
                    <input type="file" name="document_file" class="form-control-file">
                    
                    <?php
                      $documentFile = $company['document_file'] ?? '';
                      $hasDocument = !empty($documentFile);
                      $documentUrl = $hasDocument ? rtrim(env('BASE_UPLOAD_URL') ?? '', '/') . '/' . esc($documentFile) : '';
                    ?>
                    <?php if ($hasDocument): ?>
                    <a href="<?= $documentUrl ?>" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">
                        기존 파일 보기
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>매출구분</label>
                    <select name="sales_type" class="form-control">
                        <option value="">선택</option>
                        <option value="IP" <?= ($company['sales_type'] ?? '') === 'IP' ? 'selected' : '' ?>>외부로소개(개인)</option>
                        <option value="IC" <?= ($company['sales_type'] ?? '') === 'IC' ? 'selected' : '' ?>>외부로소개(법인)</option>
                        <option value="RP" <?= ($company['sales_type'] ?? '') === 'RP' ? 'selected' : '' ?>>외부소개(개인)</option>
                        <option value="RC" <?= ($company['sales_type'] ?? '') === 'RC' ? 'selected' : '' ?>>외부소개(법인)</option>
                        <option value="SF" <?= ($company['sales_type'] ?? '') === 'SF' ? 'selected' : '' ?>>자체</option>
                        <option value="SE" <?= ($company['sales_type'] ?? '') === 'SE' ? 'selected' : '' ?>>부가서비스</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>제휴지점</label>
                <input type="text" name="coalition_company" class="form-control" value="<?= esc($company['coalition_company'] ?? '') ?>">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label>중개수수료</label>
                <input type="text" name="intro_money" class="form-control" value="<?= esc(number_format($company['intro_money'] ?? 0)) ?>">
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
        <button type="submit" class="btn btn-primary" id="btnContractUpdate">정보 수정</button>
      </div>
    </div>
  </div>
</div>
