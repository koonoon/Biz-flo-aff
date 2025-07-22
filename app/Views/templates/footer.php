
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
                    <button type="button" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium btn-confirm-ok">확인</button>
                    <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">취소</button>
                </div>
            </div>
        </div><!-- modal-dialog -->
    </div><!-- modal -->

    <!-- 메시지 얼럿 -->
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
                    <button type="button" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal" aria-label="Close">확인</button>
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
                    <h4 class="tx-success tx-semibold mg-b-20">성공</h4>
                    <p class="mg-b-20 mg-x-20 msgSuccessArea"></p>
                    <button type="button" class="btn btn-success tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-dismiss="modal" aria-label="Close">확인</button>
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
                    <button type="button" class="btn btn-danger tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-dismiss="modal" aria-label="Close">확인</button>
                </div><!-- modal-body -->
            </div><!-- modal-content -->
        </div><!-- modal-dialog -->
    </div><!-- modal -->

    <!-- 확인/취소 모달 (취소 버튼용) -->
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
    <div class="modal fade" id="modalInvalidContractDate" tabindex="-1" role="dialog" aria-labelledby="contractDateModalLabel" aria-hidden="true">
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

    <!-- 컬럼 설정 모달 -->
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
                <?php
                    $columns = [
                    '호수','사업자명','계약 상태','계약 시작일','계약 만료일','업체 상태', '상세보기',
                    '고유번호', '사업자 유형', '결제일', '결제금액', '결제수단', '계산서발행',
                    '계약 기간(월)', '사업자명', '업종', '업태', '사업자등록번호', '법인등록번호', '대표자명',
                    '대표자 연락처', '신규계약주소', '매출구분', '중개수수료','상세보기'
                    ];
                ?>
                <?php foreach ($columns as $col): ?>
                    <div class="custom-control custom-checkbox mb-2">
                    <label class="ckbox" for="col_<?= md5($col) ?>">
                    <input type="checkbox" class="custom-control-input column-toggle" id="col_<?= md5($col) ?>" data-column="<?= $col ?>" checked>
                    <span><?= $col ?></span>
                    </label>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" id="resetColumns">기본값으로 재설정</button>
                <div>
                <button type="button" class="btn btn-light" data-dismiss="modal">취소</button>
                <button type="button" class="btn btn-primary" id="applyColumns">적용</button>
                </div>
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

    <?= $this->renderSection('script_add'); ?>

  </body>
</html>
