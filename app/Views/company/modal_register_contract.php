<div class="modal fade" id="modalRegisterContract" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content bd-0 tx-14">
      <div class="modal-header pd-x-20">
        <h6 class="tx-16 tx-bold">계약 정보 등록</h6>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body pd-20">
        <p class="mb-4">
          <strong class="tx-primary"><?= esc($company['company_name']) ?></strong>(<?= esc($company['company_number']) ?>)에 대한 새로운 계약 정보를 등록합니다.
        </p>

        <form id="formRegisterContract">
        <?= csrf_field() ?>
        <input type="hidden" name="company_id" value="<?= esc($company['company_id']) ?>">
          <div class="row row-sm">
            <div class="col-md-6">
              <div class="form-group">
                <label>계약 상태 <span class="tx-danger">*</span></label>
                <select class="form-control" name="contract_type" required>
                  <option value="1">신규</option>
                  <option value="2">이전</option>
                  <option value="3">연장</option>
                  <option value="4">재계약</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약일 <span class="tx-danger">*</span></label>
                <input type="date" class="form-control" name="contract_day" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약 시작일 <span class="tx-danger">*</span></label>
                <input type="date" class="form-control" name="start_contract" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약 만료일 <span class="tx-danger">*</span></label>
                <input type="date" class="form-control" name="end_contract" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약 기간(일)</label>
                <input type="number" class="form-control" name="contract_period" readonly>
              </div>
            </div>

            <div class="col-md-6">
                <label for="contract_month" class="tx-bold">계약 기간(월)</label>
                <input type="text" class="form-control" name="contract_month" placeholder="숫자만 입력">
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>결제금액 <span class="tx-danger">*</span></label>
                <input type="text" class="form-control" name="contract_money" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>결제수단 <span class="tx-danger">*</span></label>
                <select class="form-control" name="payment_method" required>
                    <option value="">선택</option>
                    <option value="A">자동이체</option>
                    <option value="C">카드</option>
                    <option value="B">계좌이체</option>
                    <option value="V">방문카드</option>
                    <option value="S">스마트스토어</option>
                    <option value="J">자사몰</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>결제일</label>
                <input type="text" class="form-control" name="payment_day" placeholder="예 : 매월 1일">
              </div>
            </div>

            

            <div class="col-md-6">
              <div class="form-group">
                <label>계산서/현금영수증 발행</label>
                <select class="form-control" name="payment_receipt">
                    <option value="">선택</option>
                    <option value="2">세금계산서발행</option>
                    <option value="3">현금영수증발행</option>
                    <option value="1">미발행</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>계약서</label>
                <select class="form-control" name="contract_file_type">
                    <option value="">선택</option>
                    <option value="E">전자계약</option>
                    <option value="P">서면계약</option>
                    <option value="N">미작성</option>
                </select>
                <input type="file" class="form-control mt-2" name="contract_file">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>매출구분</label>
                <select class="form-control" name="sales_type">
                    <option value="">선택</option>
                    <option value="IP">외부로소개(개인)</option>
                    <option value="IC">외부로소개(법인)</option>
                    <option value="RP">외부소개(개인)</option>
                    <option value="RC">외부소개(법인)</option>
                    <option value="SF">자체</option>
                    <option value="SE">부가서비스</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>제휴지점</label>
                <input type="text" class="form-control" name="coalition_company" placeholder="예: 영등포지점">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>중개수수료</label>
                <input type="text" class="form-control" name="intro_money" placeholder="예: 100,000">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-secondary" id="btnRegisterCancel">취소</button>
        <button type="button" class="btn btn-primary" id="btnSubmitContract">계약 등록</button>
      </div>
    </div>
  </div>
</div>