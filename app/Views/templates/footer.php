<!-- confirm modal -->
<div id="modalConfirm" class="modal fade">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5 txt-confirm"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button"
                    class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium btn-confirm-ok">확1인</button>
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                    data-dismiss="modal">취1소</button>
            </div>
        </div>
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- 로그인 실패 메시지 얼럿 -->
<div id="modalAlertMsg" class="modal fade">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5 msgArea"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                    data-dismiss="modal" aria-label="Close">확인</button>
            </div>
        </div>
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- 성공 메시지 얼럿 -->
<div id="modalAlertMsgSuccess" class="modal fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content tx-size-sm">
            <div class="modal-body tx-center pd-y-20 pd-x-20">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <i class="icon ion-ios-checkmark-outline tx-100 tx-success lh-1 mg-t-20 d-inline-block"></i>
                <h4 class="tx-success tx-semibold mg-b-20">성3공</h4>
                <p class="mg-b-20 mg-x-20 msgSuccessArea"></p>
                <button type="button"
                    class="btn btn-success tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20"
                    data-dismiss="modal" aria-label="Close">확3인</button>
            </div><!-- modal-body -->
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- 에러 메시지 얼럿 -->
<div id="modalAlertMsgError" class="modal fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content tx-size-sm">
            <div class="modal-body tx-center pd-y-20 pd-x-20">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <i class="icon icon ion-ios-close-outline tx-100 tx-danger lh-1 mg-t-20 d-inline-block"></i>
                <h4 class="tx-danger  tx-semibold mg-b-20 msgErrorArea"></h4>
                <p class="mg-b-20 mg-x-20 msgErrorDetailArea"></p>
                <button type="button"
                    class="btn btn-danger tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20"
                    data-dismiss="modal" aria-label="Close">확4인</button>
            </div><!-- modal-body -->
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- 비상주 등록 취소 모달 (취소 버튼용) -->
<div class="modal fade" id="modalCancelConfirm" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>지금까지 입력된 내용이 사라집니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">예</button>
                <button type="button" class="btn btn-primary" id="confirmCancel">아니오</button>
            </div>
        </div>
    </div>
</div>

<!-- 등록 완료 모달 -->
<div class="modal fade" id="modalRegisterSuccess" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>신규 업체 정보가 등록되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약일 오류 모달 -->
<div class="modal fade" id="modalInvalidContractDate" tabindex="-1" role="dialog"
    aria-labelledby="contractDateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content tx-center">
            <div class="modal-header">
                <h6 class="modal-title">Bizflo</h6>
            </div>
            <div class="modal-body">
                계약 만료일은 계약 시작일보다<br>이후 날짜여야 합니다.
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 비상주 업체 컬럼 설정 모달 -->
<div class="modal fade" id="columnSettingsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <div class="row">
                        <?php
                        $columns = [
                            //'column_setting' => '컬럼설정',
                            'company_room'       => '호수',
                            'company_name'       => '사업자명',
                            'company_type'       => '사업자유형',
                            'contract_type'      => '계약 상태',
                            'contract_day'       => '계약일',
                            'start_contract'     => '계약 시작일',
                            'end_contract'       => '계약 만료일',
                            'contract_month'     => '계약 기간(월)',
                            'memo'               => '메모',
                            'contract_money'     => '결제금액',
                            'payment_day'        => '결제일',
                            'payment_method'     => '결제수단',
                            'payment_receipt'    => '계산서발행',
                            'company_item'       => '업종',
                            'company_industry'   => '업태',
                            'company_businessnum' => '사업자등록번호',
                            'corporation_number' => '법인등록번호',
                            'ceo_name'           => '대표자명',
                            'ceo_number'         => '대표자 연락처',
                            'company_address'    => '신규계약주소',
                            'sales_type'         => '매출구분',
                            'intro_money'        => '중개수수료',
                            'document_type'      => '계약서',
                            'coalition_company'  => '제휴지점',
                            'costaff_name_1'     => '담당자1',
                            'costaff_name_2'     => '담당자2',
                            'costaff_name_3'     => '담당자3',
                        ];

                        // 기본적으로 체크 + 수정 불가 항목
                        $defaultChecked = [
                            'column_setting',
                            'company_room',
                            'company_name',
                            'contract_type',
                            'start_contract',
                            'end_contract',
                            'contract_month',
                            'company_status',
                            'memo'
                        ];

                        // 2열로 분할
                        $chunks = array_chunk($columns, ceil(count($columns) / 2), true);
                        ?>

                        <?php foreach ($chunks as $chunk): ?>
                        <div class="col-md-6">
                            <?php foreach ($chunk as $colKey => $label): ?>
                            <div class="custom-control custom-checkbox columndiv">
                                <label class="custom-control-label ckbox" for="col_<?= $colKey ?>">
                                    <input type="checkbox" class="custom-control-input column-toggle"
                                        id="col_<?= $colKey ?>" data-column="<?= $colKey ?>"
                                        <?= in_array($colKey, $defaultChecked) ? 'checked disabled' : '' ?>>
                                    <span><?= $label ?></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" id="resetColumns">기본값으로 재설정</button>
                <div>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">취소</button>
                    <button type="button" class="btn btn-primary" id="applyColumns">적용</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!--  상주업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalReside" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'contract_type' => '계약 상태',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'contract_day' => '계약일',
                        //'company_occupancy' => '업체 유형',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_item'       => '업종',
                        'company_industry'   => '업태',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                        'costaff_name_1'     => '담당자1',
                        'costaff_name_2'     => '담당자2',
                        'costaff_name_3'     => '담당자3',
                    ];
                    $defaultCheckedReside = ['room_number', 'room_type', 'room_status', 'company_name', 'contract_type', 'start_contract', 'end_contract', 'contract_month', 'contract_money', 'memo', 'company_occupancy', 'column_setting'];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                    <div class="col-6 mb-2">
                        <label class="ckbox">
                            <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                <?= in_array($key, $defaultCheckedReside) ? 'checked' : '' ?>>
                            <span><?= esc($label) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsReside" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsReside" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>


<!-- 상태 변경 확인 모달 -->
<div id="statusChangeModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">확인</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p id="statusChangeMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" id="statusConfirmBtn" class="btn btn-primary btn-sm">확인</button>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">취소</button>
            </div>
        </div>
    </div>
</div>

<!-- 알림용 모달 (정상 / 연장 대상) -->
<div class="modal fade" id="statusAlertModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-uppercase tx-inverse tx-bold">알림</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body pd-20">
                <p id="statusAlertMessage" class="mg-b-0"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 저장 성공 모달 -->
<div class="modal fade" id="saveSuccessModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body tx-center">
                <p>업체 정보가 저장되었습니다.</p>
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 저장 실패 모달 -->
<div class="modal fade" id="saveFailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body tx-center">
                <p>입력되지 않은 필수 항목이 있거나 유효하지 않은 값이 있습니다. 다시 확인해주세요.</p>
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 취소 확인 모달 -->
<div class="modal fade" id="cancelConfirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body tx-center">
                <p>입력된 내용은 저장되지 않습니다.<br>정말 취소하시겠습니까?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-primary" id="btnConfirmCancel">확인</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- 취소 확인 모달 -->
<div class="modal fade" id="modalConfirmCancel" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14 text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>입력된 내용은 저장되지 않습니다.<br>정말 취소하시겠습니까?</p>
                <button type="button" class="btn btn-primary btn-sm mr-2" id="btnCancelConfirm">확인</button>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"
                    id="btnCancelDismiss">취소</button>
            </div>
        </div>
    </div>
</div>

<!-- 필수항목 누락 경고 모달 -->
<div class="modal fade" id="modalValidationError" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14 text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>입력되지 않은 필수 항목이 있거나<br>유효하지 않은 값이 있습니다. 다시 확인해주세요.</p>
                <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 성공 모달 -->
<div class="modal fade" id="modalUpdateSuccess" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14 text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>계약 정보가 수정되었습니다.</p>
                <button type="button" class="btn btn-primary btn-sm" id="btnSuccessConfirm">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약 연장 확인 모달 -->
<div class="modal fade" id="modalContractExtendConfirm" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">계약 연장 확인</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-0">새로운 계약을 추가하여 연장 처리하시겠습니까?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
                <button type="button" class="btn btn-primary" id="btnConfirmExtend">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약서 미등록 알림 모달 -->
<div id="modalNoContractFile" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-body pd-20 text-center">
                <p class="mg-b-0">계약서가 등록되어 있지 않습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약서 등록 취소버튼 알림 모달 -->
<div class="modal fade" id="modalConfirmRegisterCancel" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">입력된 내용은 저장되지 않습니다.<br>정말 취소하시겠습니까?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-13" id="btnRegisterCancelConfirm">확인</button>
                <button type="button" class="btn btn-secondary tx-13" id="btnRegisterCancelDismiss">취소</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약서 등록 유효성 오류 모달 -->
<div class="modal fade" id="modalValidationError" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">입력되지 않은 필수 항목이 있거나 유효하지 않은 값이 있습니다. 다시 확인해주세요.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-13" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 등록 성공 모달 -->
<div class="modal fade" id="modalSuccessRegisterContract" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">계약 정보가 등록되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-13" id="btnSuccessRegConfirm">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 룸 등록 성공 모달 -->
<div class="modal fade" id="roomSuccessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content roommo">
            <div class="modal-body text-center pd-20">
                <p id="roomSuccessMessage" class="mb-3">룸이 등록되었습니다.</p>
                <button type="button" class="btn btn-primary btn-sm px-4" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 룸 삭제 성공 모달 -->
<div class="modal fade" id="modalRoomDeleteSuccess" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14 roommo">
            <div class="modal-body pd-20">
                <p class="mg-b-5" id="roomDeleteSuccessMessage">룸이 삭제되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!--  입주 중일 경우 삭제 제한 모달 -->
<div class="modal fade" id="modalRoomDeleteBlocked" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-body pd-20">
                <p class="mg-b-5" id="roomDeleteBlockedMessage">입주 중인 룸은 삭제할 수 없습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!--  상주업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalReside" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'contract_type' => '계약 상태',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_item'       => '업종',
                        'company_industry'   => '업태',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                    ];
                    $defaultCheckedReside = ['room_number', 'room_type', 'room_status', 'company_name', 'contract_type', 'start_contract', 'end_contract', 'contract_month', 'contract_money', 'memo', 'column_setting'];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                    <div class="col-6 mb-2">
                        <label class="ckbox">
                            <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                <?= in_array($key, $defaultCheckedReside) ? 'checked' : '' ?>>
                            <span><?= esc($label) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsReside" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsReside" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>

<!-- 종료업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalTerminated" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'contract_type' => '계약 상태',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'company_occupancy' => '업체 유형',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_item'       => '업종',
                        'company_industry'   => '업태',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                    ];
                    $defaultCheckedTerminated = [
                        'memo',
                        'company_room',
                        'company_name',
                        'company_occupancy',
                        'end_contract',
                        'contract_month',
                        'contract_money',
                        'ceo_name',
                        'ceo_number',
                        'column_setting'
                    ];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                    <div class="col-6 mb-2">
                        <label class="ckbox">
                            <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                <?= in_array($key, $defaultCheckedTerminated) ? 'checked' : '' ?>>
                            <span><?= esc($label) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsTerminated" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsTerminated" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>

<!--  연장업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalExtension" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'company_occupancy' => '업체 유형',
                        'contract_type' => '계약 상태',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_item'       => '업종',
                        'company_industry'   => '업태',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                    ];
                    $defaultCheckedReside = ['room_number', 'room_type', 'room_status', 'company_name', 'company_occupancy', 'contract_type', 'start_contract', 'end_contract', 'contract_month', 'contract_money', 'memo', 'column_setting'];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                    <div class="col-6 mb-2">
                        <label class="ckbox">
                            <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                <?= in_array($key, $defaultCheckedReside) ? 'checked' : '' ?>>
                            <span><?= esc($label) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsExtension" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsExtension" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>

<!-- 미수업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalReceivable" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'contract_type' => '계약 상태',
                        'company_occupancy' => '업체 유형',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_item'       => '업종',
                        'company_industry'   => '업태',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                        'receivable_date'        => '미수 업체 등록일',
                    ];
                    $defaultCheckedReceivable = ['room_number', 'room_type', 'room_status', 'company_occupancy', 'company_name', 'contract_type', 'start_contract', 'end_contract', 'contract_month', 'memo', 'receivable_date', 'column_setting'];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                    <div class="col-6 mb-2">
                        <label class="ckbox">
                            <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                <?= in_array($key, $defaultCheckedReceivable) ? 'checked' : '' ?>>
                            <span><?= esc($label) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsReceivable" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsReceivable" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>

<!-- 미수 상태 변경 확인 모달 -->
<div class="modal fade" id="modalNopayment" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">확인</h6>
                <button type="button" class="close btn-close-nopayment" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">업체 상태를 “미수 업체”로 변경 시 해당 업체는<br>미수 업체 관리로 이동됩니다. 계속하시겠습니까?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary tx-13 btn-cancel-nopayment">취소</button>
                <button type="button" class="btn btn-primary tx-13" id="confirmNopayment">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 📌 메모 수정 모달 -->
<div class="modal fade" id="memoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <input type="hidden" id="csrfName" value="<?= csrf_token() ?>">
    <input type="hidden" id="csrfHash" value="<?= csrf_hash() ?>">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold mg-b-0">메모</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <textarea id="memoTextarea" rows="6" class="form-control"></textarea>

                 <div class="text-right mt-2">
                        <small><span id="memoCharCount">0</span> / 50,000자</small>
                    </div>
                <input type="hidden" id="memoCompanyId">
            </div>

            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-primary" id="btnSaveMemo">저장</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
            </div>
        </div>
    </div>
</div>

    <!--엑셀 업로드 시 로딩 스피너-->
    <div class="modal fade" id="modalLoading" tabindex="-1" role="dialog"
            data-backdrop="static" data-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content text-center p-4">
                <svg class="loading-ring mb-3" viewBox="0 0 44 44" aria-hidden="true" focusable="false">
                    <circle class="ring-track" cx="22" cy="22" r="18" fill="none" stroke-width="4"></circle>
                    <circle class="ring-spin"  cx="22" cy="22" r="18" fill="none" stroke-width="4"
                            stroke-linecap="round"></circle>
                </svg>
            <div class="spinner-border mb-3" role="status" aria-hidden="true"></div>
            <div class="h6 mb-0">처리 중...</div>
            <small class="text-muted d-block mt-1">잠시만 기다려주세요</small>
            </div>
        </div>
    </div>

    <?php
    $errCompany = session('excel_error_company_detail') ?? [];
    $errContract = session('excel_error_contract_detail') ?? [];
    $rowsOnly = [];

    // 각 배열에서 row만 수집
    foreach ($errCompany as $e) { if (isset($e['row'])) $rowsOnly[] = (int)$e['row']; }
    foreach ($errContract as $e) { if (isset($e['row'])) $rowsOnly[] = (int)$e['row']; }

    // 중복 제거 + 오름차순
    $rowsOnly = array_values(array_unique($rowsOnly));
    sort($rowsOnly);
    ?>
    <!-- 결과 상태를 전달받을 숨김 엘리먼트 -->
    <div id="excelResult"
        data-status="<?= session('excel_status') ?: '' ?>"
        data-count="<?= session('excel_count') ?: '' ?>"
        data-message="<?= session('excel_message') ?: '' ?>"
        data-rows-company='<?= htmlspecialchars(json_encode(session('excel_error_company_detail') ?? []), ENT_QUOTES, "UTF-8") ?>'
        data-rows-contract='<?= htmlspecialchars(json_encode(session('excel_error_contract_detail') ?? []), ENT_QUOTES, "UTF-8") ?>'
        hidden></div>

    <!-- 성공 모달 -->
    <div class="modal fade" id="modalExcelSuccess" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content text-center p-4">
        <h5 class="text-success mb-3">업체 등록 완료</h5>
        <p class="mb-4">총 <b id="excelSuccessCount">0</b>건의 업체 정보가 성공적으로 등록되었습니다.</p>
        <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
        </div>
    </div>
    </div>

    <!-- 시스템 오류 모달 -->
    <div class="modal fade" id="modalExcelSystemError" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content text-center p-4">
        <h5 class="text-danger mb-3">업체 등록 실패</h5>
        <p id="excelSystemErrorMsg" class="mb-4">파일 처리 중 알 수 없는 오류가 발생했습니다.</p>
        <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
        </div>
    </div>
    </div>

   <!-- 엑셀 형식 오류 모달 -->
    <div class="modal fade" id="modalExcelDataError" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content p-4">
            <h5 class="text-danger text-center mb-3">업체 등록 실패</h5>
            <p class="text-center mb-2">엑셀 파일 내 데이터 형식이 올바르지 않습니다.</p>

            <!-- 시트1 오류 표시 영역 -->
            <div id="sheet1ErrorBlock" style="display: none">
                <label class="small text-muted d-block mb-2">시트1 (업체정보)</label>
                <ul id="excelDataErrorListSheet1" class="text-left small mb-3">
                    <?php foreach ($errCompany as $e): ?>
                        <li><?= esc($e['row'] ?? '?') ?>행 — <?= esc($e['reason'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- 시트2 오류 표시 영역 -->
            <div id="sheet2ErrorBlock" style="display: none">
                <label class="small text-muted d-block mb-2">시트2 (계약정보)</label>
                <ul id="excelDataErrorListSheet2" class="text-left small mb-3">
                    <?php foreach ($errContract as $e): ?>
                        <li><?= esc($e['row'] ?? '?') ?>행 — <?= esc($e['reason'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- fallback: 리스트가 없을 경우만 텍스트에 행 번호 출력 -->
            <label class="small text-muted d-block mb-2">행 번호:</label>
            <textarea id="excelDataErrorRows" class="form-control mb-4" rows="4" readonly></textarea>

            <div class="text-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
            </div>
        </div>
    </div>


    <!-- 미수 선택 모달 -->
    <div class="modal fade" id="modalToUnpaid" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">확인</h6></div>
            <div class="modal-body">
                계약 상태를 <b>'미수'</b>로 변경 시 업체 정보가<br>
                '미수 업체 관리' 메뉴로 이동합니다.
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" id="btnUnpaidCancel">취소</button>-->
                <button type="button" class="btn btn-primary btn-sm" id="btnUnpaidOk">확인</button>
            </div>
            </div>
        </div>
    </div>

        <!-- 종료 선택 모달 -->
    <div class="modal fade" id="modalToEnded" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">확인</h6></div>
            <div class="modal-body">
                계약 상태를 <b>'종료'</b>로 변경 시 업체 정보가<br>
                '종료 업체 관리' 메뉴로 이동합니다.
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" id="btnEndedCancel">취소</button>-->
                <button type="button" class="btn btn-primary btn-sm" id="btnEndedOk">확인</button>
            </div>
            </div>
        </div>
    </div>

<script src="<?= base_url('assets/lib/jquery/jquery.js'); ?>"></script>
<script src="<?= base_url('assets/lib/popper.js/popper.js'); ?>"></script>
<script src="<?= base_url('assets/lib/bootstrap/bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js'); ?>"></script>
<script src="<?= base_url('assets/lib/moment/moment.js'); ?>"></script>
<script src="<?= base_url('assets/lib/jquery-ui/jquery-ui.js'); ?>"></script>
<script src="<?= base_url('assets/lib/jquery-switchbutton/jquery.switchButton.js'); ?>"></script>
<script src="<?= base_url('assets/lib/peity/jquery.peity.js'); ?>"></script>
<script src="<?= base_url('assets/lib/highlightjs/highlight.pack.js'); ?>"></script>
<script src="<?= base_url('assets/lib/select2/js/select2.min.js'); ?>"></script>
<script src="<?= base_url('assets/lib/jquery-toggles/toggles.min.js'); ?>"></script>
<script src="<?= base_url('assets/lib/jt.timepicker/jquery.timepicker.js'); ?>"></script>
<!-- <script src="<?= base_url('assets/lib/spectrum/spectrum.js'); ?>"></script> -->
<!-- <script src="<?= base_url('assets/lib/jquery.maskedinput/jquery.maskedinput.js'); ?>"></script> -->
<!-- <script src="<?= base_url('assets/lib/bootstrap-tagsinput/bootstrap-tagsinput.js'); ?>"></script> -->
<!-- <script src="<?= base_url('assets/lib/ion.rangeSlider/js/ion.rangeSlider.min.js'); ?>"></script> -->
<script src="<?= base_url('assets/lib/parsleyjs/parsley.js'); ?>"></script>
<!-- <script src="<?= base_url('assets/lib/datatables/jquery.dataTables.js'); ?>"></script> -->
<!-- <script src="<?= base_url('assets/lib/datatables-responsive/dataTables.responsive.js'); ?>"></script> -->

<script src="<?= base_url('assets/js/bracket.js'); ?>"></script>

<script src="<?= base_url('js/common.js'); ?>"></script>
<script src="<?= base_url('js/current_time.js'); ?>"></script>


<?= $this->renderSection('script_add'); ?>

</body>

</html>