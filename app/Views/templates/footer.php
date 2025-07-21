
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
