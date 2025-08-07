<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>

<form id="formUpdateCompany" method="post" action="<?= site_url('company/reside-update/' . $company['id']) ?>">
    <?= csrf_field() ?>
    <div class="br-pagebody pd-x-20 pd-sm-x-30" data-save-result="<?= session('save_result') ?>">
        <div class="br-section-wrapper">
            <!-- 1. 상단 요약 정보 -->
            <div class="d-flex justify-content-between align-items-start mb-4">
                <a href="<?= site_url('company/reside') ?>" class="btn btn-secondary btn-sm">목록 보기</a>
                <div>
                </div>
                <div id="editControls" class="d-flex gap-2 edit-top">
                    <button type="button" class="btn btn-warning btn-sm" id="btnEditCompany">정보 수정</button>
                    <button type="button" class="btn btn-success btn-sm" id="btnOpenExtendModal"
                        data-company-id="<?= esc($company['id']) ?>">
                        + 계약 추가
                    </button>
                    <button type="button" class="btn btn-primary btn-sm d-none" id="btnSaveCompany">저장</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelEdit">취소</button>
                </div>
            </div>

            <!-- 2. 상세 정보 섹션 -->
            <div class="row row-sm mb-4">
                <!-- 업체 정보 -->
                <div class="col-sm-4">
                    <div class="card custom-card pd-20">
                        <div class="companytop">
                            <h5 class="tx-bold"><?= esc($company['company_name']) ?></h5>
                            <?php
            $statusLabels = [
              '1' => '신규',
              '2' => '이전',
              '3' => '연장',
              '4' => '재계약',
              '5' => '종료',
              '6' => '미수',
            ];

            $statusClasses = [
              '1' => 'contract-newtop',
              '2' => 'contract-extendtop',
              '3' => 'contract-prevtop',
              '4' => 'contract-renewtop',
              '5' => 'contract-endtop',
              '6' => 'contract-nometop',
            ];

            $contractTypeKey = $latestContractType ?? $company['contract_type'] ?? '';
            $statusText  = $statusLabels[$contractTypeKey] ?? '-';
            $statusClass = $statusClasses[$contractTypeKey] ?? '';

            $contractTypeSelected = $latestContractType ?? $company['contract_type'] ?? '';
        ?>
                            <!-- ✅ 보기 모드 라벨 -->
                            <span class="status-badge  <?= esc($statusClass) ?>">
                                <?= esc($statusText) ?>
                            </span>
                        </div>
                        <hr class="modalline">
                        <!-- ✅ 보기 모드 -->
                        <div class="view-mode">
                            <div class="row">
                                <div class="col-sm-6 mb-2">입주룸: <?= esc($company['room_number']) ?> -
                                    <?= esc($company['room_type']) ?></div>
                                <div class="col-sm-6 mb-2">호수: <?= esc($company['company_room']) ?></div>
                                <?php
                $companyTypes = [
                  'C' => '법인사업자',
                  'P' => '개인사업자',
                  'E' => '기타',
                ];
              ?>
                                <div class="col-sm-6 mb-2">사업자 유형:
                                    <?= esc($companyTypes[$company['company_type']] ?? '-') ?></div>
                                <div class="col-sm-6 mb-2">대표자명: <?= esc($company['ceo_name']) ?></div>

                                <div class="col-sm-6 mb-2">사업자등록번호: <?= esc($company['company_businessnum']) ?: '-' ?>
                                </div>
                                <div class="col-sm-6 mb-2">법인등록번호: <?= esc($company['corporation_number']) ?></div>

                                <div class="col-sm-6 mb-2">대표자 연락처: <?= esc($company['ceo_number']) ?></div>
                                <div class="col-sm-6 mb-2">주민등록번호: <?= esc($company['resident_number']) ?: '-' ?></div>

                                <div class="col-sm-6 mb-2">업종: <?= esc($company['company_item']) ?></div>
                                <div class="col-sm-6 mb-2">업태: <?= esc($company['company_industry']) ?></div>

                                <div class="col-sm-6 mb-2">신규 계약 주소: <?= esc($company['company_address']) ?></div>
                            </div>
                        </div>

                        <!-- ✅ 편집 모드 -->
                        <div class="edit-mode d-none">
                            <div class="row">
                                <div class="col-sm-6 mb-2">
                                    <label>입주룸</label>
                                    <select name="room_id" class="form-control" required>
                                        <option value="">:: 선택하세요 ::</option>
                                        <?php foreach ($roomList as $room): ?>
                                        <option value="<?= $room['id'] ?>"
                                            <?= $room['id'] == $company['room_id'] ? 'selected' : '' ?>>
                                            <?= esc($room['room_number'] . ' - ' . $room['room_type']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>호수</label>
                                    <input type="text" class="form-control" name="company_room"
                                        value="<?= esc($company['company_room']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>사업자 유형</label>
                                    <select class="form-control" name="company_type">
                                        <option value="C" <?= $company['company_type'] === 'C' ? 'selected' : '' ?>>
                                            법인사업자</option>
                                        <option value="P" <?= $company['company_type'] === 'P' ? 'selected' : '' ?>>
                                            개인사업자</option>
                                        <option value="E" <?= $company['company_type'] === 'E' ? 'selected' : '' ?>>기타
                                        </option>
                                    </select>
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>대표자명</label>
                                    <input type="text" class="form-control" name="ceo_name"
                                        value="<?= esc($company['ceo_name']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>사업자등록번호</label>
                                    <input type="text" class="form-control" name="company_businessnum"
                                        value="<?= esc($company['company_businessnum']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>법인등록번호</label>
                                    <input type="text" class="form-control" name="corporation_number"
                                        value="<?= esc($company['corporation_number']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>대표자 연락처</label>
                                    <input type="text" class="form-control" name="ceo_number"
                                        value="<?= esc($company['ceo_number']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>주민등록번호</label>
                                    <input type="text" class="form-control" name="resident_number"
                                        value="<?= esc($company['resident_number']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>업종</label>
                                    <input type="text" class="form-control" name="company_item"
                                        value="<?= esc($company['company_item']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>업태</label>
                                    <input type="text" class="form-control" name="company_industry"
                                        value="<?= esc($company['company_industry']) ?>">
                                </div>

                                <div class="col-sm-12 mb-2">
                                    <label>신규 계약 주소</label>
                                    <input type="text" class="form-control" name="company_address"
                                        value="<?= esc($company['company_address']) ?>">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- 담당자 정보 -->
                <div class="col-sm-4">
                    <div class="card custom-card pd-20">
                        <h5 class="tx-bold">담당자 정보</h5>
                        <hr class="hrline">
                        <!-- 보기 모드 -->
                        <div class="view-mode">
                            <?php if (!empty($staffs)): ?>
                            <?php foreach ($staffs as $staff): ?>
                            <p>
                                <?= esc($staff['costaff_name']) ?><br>
                                (<?= esc($staff['costaff_email']) ?>, <?= esc($staff['costaff_mobile']) ?>)
                            </p>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p>-</p>
                            <?php endif; ?>
                        </div>

                        <!-- 편집 모드 -->
                        <div class="edit-mode d-none">
                            <div id="managerArea">
                                <?php foreach ($staffs as $i => $staff): ?>
                                <div class="manager-item mb-4">
                                    <div class="form-group row mb-2">
                                        <label class="col-sm-3 col-form-label tx-bold">담당자명</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="costaff_name_<?= $i ?>" class="form-control"
                                                value="<?= esc($staff['costaff_name']) ?>">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-2">
                                        <label class="col-sm-3 col-form-label tx-bold">이메일</label>
                                        <div class="col-sm-9">
                                            <input type="email" name="costaff_email_<?= $i ?>" class="form-control"
                                                value="<?= esc($staff['costaff_email']) ?>">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-2">
                                        <label class="col-sm-3 col-form-label tx-bold">휴대폰</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="costaff_mobile_<?= $i ?>" class="form-control"
                                                value="<?= esc($staff['costaff_mobile']) ?>">
                                        </div>
                                    </div>

                                    <span class="tx-danger tx-13 remove-manager ms-3 mancursor" role="button">담당자
                                        삭제</span>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <span class="tx-primary tx-bold add-manager mancursor" role="button">담당자 추가하기 +</span>
                        </div>


                    </div>
                </div>

                <!-- 메모 -->
                <div class="col-sm-4">
                    <div class="card custom-card card-scroll pd-20">
                        <h5 class="tx-bold">메모</h5>
                        <hr class="hrline">

                        <!-- 보기 모드 -->
                        <div class="view-mode">
                            <p><?= nl2br(esc($company['memo'])) ?: '-' ?></p>
                        </div>

                        <!-- 수정 모드 -->
                        <div class="edit-mode d-none">
                            <textarea name="memo" class="form-control" rows="8"><?= esc($company['memo']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 계약 상태 필터 -->
            <div id="contractSection" class="mb-3" data-company-id="<?= esc($company['id']) ?>">
                <label for="contract_status" class="d-block mb-1 tx-bold ">상태</label>
                <div class="d-flex gap-2 bot-search">
                    <select id="contract_status" class="form-control form-control-sm wd-120 constatus">
                        <option value="">전체</option>
                        <option value="1" <?= $filterStatus == '1' ? 'selected' : '' ?>>신규</option>
                        <option value="2" <?= $filterStatus == '2' ? 'selected' : '' ?>>이전</option>
                        <option value="3" <?= $filterStatus == '3' ? 'selected' : '' ?>>연장</option>
                        <option value="4" <?= $filterStatus == '4' ? 'selected' : '' ?>>재계약</option>
                        <option value="5" <?= $filterStatus == '5' ? 'selected' : '' ?>>종료</option>
                    </select>
                    <button type="button" id="btnContractFilter" class="btn btn-primary btn-sm">적용</button>
                </div>
            </div>


            <!-- 3. 계약 목록 (단건 또는 반복문 가능) -->
            <div class="table-responsive">
                <table class="table table-bordered mg-b-0 contable">
                    <thead class="thead-colored bg-gray-200">
                        <tr>
                            <!--<th>계약 ID</th>-->
                            <th>상태</th>
                            <th>계약일</th>
                            <th>계약 시작일</th>
                            <th>계약 만료일</th>
                            <th>계약 기간(월)</th>
                            <th>결제금액</th>
                            <th>결제수단</th>
                            <th>계산서/현금영수증 발행</th>
                            <th>결제일</th>
                            <th>매출구분</th>
                            <th>중개수수료</th>
                            <th>제휴지점</th>
                            <th>계약서</th>
                        </tr>
                    </thead>
                    <tbody class="view-mode">
                        <?php foreach ($contracts as $contract): ?>
                        <tr>
                            <!--<td>
                <a href="#" class="open-edit-contract" data-contract-id="<?= esc($contract['contract_id']) ?>">
                  <?= esc($contract['contract_id']) ?>
                </a>
              </td>-->
                            <?php
                $contractTypeLabels = [
                  1 => '신규',
                  2 => '이전',
                  3 => '연장',
                  4 => '재계약',
                  5 => '종료',
                  6 => '미수',
                ];

               $contractTypeClasses = [
                  1 => 'contract-new',
                  2 => 'contract-extend',
                  3 => 'contract-prev',
                  4 => 'contract-renew',
                  5 => 'contract-end',
                  6 => 'contract-nome',
                ];

                $type = $contract['contract_type'];
              ?>
                            <td>
                                <span class="contract-badge <?= esc($contractTypeClasses[$type] ?? '') ?>">
                                    <?= esc($contractTypeLabels[$type] ?? '-') ?>
                                </span>
                            </td>
                            <td><?= esc($contract['contract_day']) ?></td>
                            <td><?= esc($contract['start_contract']) ?></td>
                            <td><?= esc($contract['end_contract']) ?></td>
                            <td><?= esc($contract['contract_month']) ?>개월</td>
                            <td><?= number_format($contract['contract_money']) ?> 원</td>
                            <?php
                $paymentmethod = [
                  'A' => '자동이체',
                  'C' => '카드',
                  'B' => '계좌이체',
                  'V' => '방문카드',
                  'S' => '스마트스토어',
                  'J' => '자사몰'
                ];
              ?>
                            <td><?= esc($paymentmethod[$contract['payment_method']] ?? '-') ?></td>
                            <?php
                $paymentReceipt = [
                  1 => '미발행',
                  2 => '세금계산서발행',
                  3 => '현금영수증발행'
                ];
              ?>
                            <td><?= esc($paymentReceipt[$contract['payment_receipt']] ?? '-') ?></td>
                            <td><?= esc($contract['payment_day']) ?></td>
                            <?php
                $salesTypes = [
                  'IP' => '외부로소개(개인)',
                  'IC' => '외부로소개(법인)',
                  'RP' => '외부소개(개인)',
                  'RC' => '외부소개(법인)',
                  'SF' => '자체',
                  'SE' => '부가서비스'
                ];
              ?>
                            <td><?= esc($salesTypes[$contract['sales_type']] ?? '-') ?></td>
                            <td><?= number_format($contract['intro_money']) ?></td>
                            <td><?= esc($contract['coalition_company']) ?></td>
                            <?php
                $documentTypes = [
                  'E' => '전자계약',
                  'P' => '서면계약',
                  'N' => '미작성'
                ];
              ?>
                            <td><?= esc($documentTypes[$contract['document_type']] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <?php $total = count($contracts); ?>
                    <!-- 편집 모드 -->
                    <tbody class="edit-mode d-none">
                        <?php foreach ($contracts as $i => $c): ?>
                        <?php $isLast = ($i === $total - 1); ?>
                        <tr>
                            <input type="hidden" name="contracts[<?= $i ?>][id]" value="<?= esc($c['id']) ?>">

                            <!-- 상태 -->
                            <td>
                                <select name="contracts[<?= $i ?>][contract_type]"
                                    class="form-control form-control-sm contract-type-select"
                                    data-last="<?= $isLast ? '1' : '0' ?>">
                                    <option value="1" <?= $c['contract_type']=='1'?'selected':'' ?>>신규</option>
                                    <option value="2" <?= $c['contract_type']=='2'?'selected':'' ?>>이전</option>
                                    <option value="3" <?= $c['contract_type']=='3'?'selected':'' ?>>연장</option>
                                    <option value="4" <?= $c['contract_type']=='4'?'selected':'' ?>>재계약</option>
                                    <?php if ($isLast): ?>
                                    <!-- ✅ 마지막 계약에서만 선택 가능 -->
                                    <option value="5" <?= $c['contract_type']=='5'?'selected':'' ?>>종료</option>
                                    <option value="6" <?= $c['contract_type']=='6'?'selected':'' ?>>미수</option>
                                    <?php endif; ?>
                                </select>
                            </td>

                            <!-- 날짜류 -->
                            <td><input type="date" name="contracts[<?= $i ?>][contract_day]"
                                    class="form-control form-control-sm" value="<?= esc($c['contract_day']) ?>"></td>
                            <td><input type="date" name="contracts[<?= $i ?>][start_contract]"
                                    class="form-control form-control-sm" value="<?= esc($c['start_contract']) ?>"></td>
                            <td><input type="date" name="contracts[<?= $i ?>][end_contract]"
                                    class="form-control form-control-sm" value="<?= esc($c['end_contract']) ?>"></td>

                            <!-- 숫자 -->
                            <td><input type="number" name="contracts[<?= $i ?>][contract_month]"
                                    class="form-control form-control-sm" value="<?= esc($c['contract_month']) ?>"></td>
                            <td><input type="number" name="contracts[<?= $i ?>][contract_money]"
                                    class="form-control form-control-sm" value="<?= esc($c['contract_money']) ?>"></td>

                            <!-- 결제/증빙 -->
                            <td>
                                <select name="contracts[<?= $i ?>][payment_method]"
                                    class="form-control form-control-sm">
                                    <option value="A" <?= $c['payment_method']=='A'?'selected':'' ?>>자동이체</option>
                                    <option value="B" <?= $c['payment_method']=='B'?'selected':'' ?>>계좌이체</option>
                                    <option value="C" <?= $c['payment_method']=='C'?'selected':'' ?>>카드</option>
                                    <option value="V" <?= $c['payment_method']=='V'?'selected':'' ?>>방문카드</option>
                                    <option value="S" <?= $c['payment_method']=='S'?'selected':'' ?>>스마트스토어</option>
                                    <option value="J" <?= $c['payment_method']=='J'?'selected':'' ?>>자사몰</option>
                                </select>
                            </td>
                            <td>
                                <select name="contracts[<?= $i ?>][payment_receipt]"
                                    class="form-control form-control-sm">
                                    <option value="1" <?= $c['payment_receipt']=='1'?'selected':'' ?>>미발행</option>
                                    <option value="2" <?= $c['payment_receipt']=='2'?'selected':'' ?>>세금계산서발행</option>
                                    <option value="3" <?= $c['payment_receipt']=='3'?'selected':'' ?>>현금영수증발행</option>
                                </select>
                            </td>

                            <!-- 결제일 -->
                            <td>
                                <input type="text" name="contracts[<?= $i ?>][payment_day]"
                                    class="form-control form-control-sm" value="<?= esc($c['payment_day']) ?>">
                            </td>

                            <!-- 매출구분/수수료/제휴 -->
                            <td>
                                <select name="contracts[<?= $i ?>][sales_type]" class="form-control form-control-sm">
                                    <option value="IP" <?= $c['sales_type']=='IP'?'selected':'' ?>>외부로소개(개인)</option>
                                    <option value="IC" <?= $c['sales_type']=='IC'?'selected':'' ?>>외부로소개(법인)</option>
                                    <option value="RP" <?= $c['sales_type']=='RP'?'selected':'' ?>>외부소개(개인)</option>
                                    <option value="RC" <?= $c['sales_type']=='RC'?'selected':'' ?>>외부소개(법인)</option>
                                    <option value="SF" <?= $c['sales_type']=='SF'?'selected':'' ?>>자체</option>
                                    <option value="SE" <?= $c['sales_type']=='SE'?'selected':'' ?>>부가서비스</option>
                                </select>
                            </td>
                            <td><input type="number" name="contracts[<?= $i ?>][intro_money]"
                                    class="form-control form-control-sm" value="<?= esc($c['intro_money']) ?>"></td>
                            <td><input type="text" name="contracts[<?= $i ?>][coalition_company]"
                                    class="form-control form-control-sm" value="<?= esc($c['coalition_company']) ?>">
                            </td>
                            <td>
                                <select name="contracts[<?= $i ?>][document_type]" class="form-control form-control-sm">
                                    <option value="E" <?= $c['document_type']=='E'?'selected':'' ?>>전자계약</option>
                                    <option value="P" <?= $c['document_type']=='P'?'selected':'' ?>>서면계약</option>
                                    <option value="N" <?= $c['document_type']=='N'?'selected':'' ?>>미작성</option>
                                </select>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>

<?= $this->include('modal/reside_contract_add') ?>
<?= $this->include('modal/reside_contract_end') ?>
<?= $this->endSection(); ?>


<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_detail.js'); ?>"></script>
<script src="<?= base_url('js/contract/reside_contract_add.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_contract_end.js'); ?>"></script>
<script src="<?= base_url('js/contract/receivable_contract.js'); ?>"></script>
<script src="<?= base_url('js/contract/filter.js'); ?>"></script>

<?= $this->endSection(); ?>