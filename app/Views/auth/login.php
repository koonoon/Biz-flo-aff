<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form action="<?= url_to('login') ?>" method="post" data-parsley-validate>
        <?= csrf_field() ?>

        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> Bizflo <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-60">가맹점 로그인</div>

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
            <input type="email" class="form-control" id="floatingEmailInput" name="email" inputmode="email" autocomplete="email" placeholder="<?= lang('Auth.email') ?>" value="<?= old('email') ?>" required>
        </div>
        <div class="form-group">
            <input type="password" class="form-control" id="floatingPasswordInput" name="password" inputmode="text" autocomplete="current-password" placeholder="<?= lang('Auth.password') ?>" required>
            <a href="" class="tx-info tx-12 d-block mg-t-10"><?= lang('Auth.forgotPassword') ?></a>
        </div>
        <div class="form-group">
            <label class="ckbox">
                <input type="checkbox" id="remember" name="remember" value="1">
                <span>로그인 유지</span>
            </label>
        </div>
        <button type="submit" class="btn btn-info btn-block"><?= lang('Auth.login') ?></button>

        </form>
        <div class="mg-t-60 tx-center"><?= lang('Auth.needAccount') ?> <a href="" class="tx-info">가입신청</a></div>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/login.js'); ?>"></script>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
