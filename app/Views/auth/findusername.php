<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form action="<?= url_to('findusername') ?>" method="post" data-parsley-validate>
        <?= csrf_field() ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">아이디 찾기</div>

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger" role="alert"><?= session('error') ?></div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= $error ?>
                        <br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= session('errors') ?>
                <?php endif ?>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success" role="alert"><?= session('message') ?></div>
        <?php endif ?>

        <div class="form-group">
            <label class="col-sm-4 form-control-label pd-l-0">대표자명</label>
            <input type="text" class="form-control" id="floatingRepresentativeNameInput" name="representative_name" inputmode="text" placeholder="대표자명을 입력해 주세요." value="<?= old('representative_name') ?>" required data-parsley-required-message="대표자명을 입력해 주세요.">
        </div>
        <div class="form-group">
            <label class="col-sm-4 form-control-label pd-l-0">휴대폰</label>
            <input type="tel" class="form-control" id="floatingMobileNumberInput" name="mobile_number" inputmode="tel" placeholder="숫자만 입력해 주세요." required data-parsley-required-message="휴대폰 번호를 입력해 주세요.">
        </div>
        <button type="submit" class="btn btn-info btn-block">확인</button>

        </form>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
