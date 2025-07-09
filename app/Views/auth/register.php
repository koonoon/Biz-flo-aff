<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<link rel="stylesheet" href="<?= base_url('css/auth/register.css'); ?>">

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary mg-t-50 mg-b-50">

    <!-- <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base"> -->
    <div class="login-wrapper wd-800 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="registerform" action="<?= url_to('register') ?>" method="post" novalidate data-parsley-validate>
        <?= csrf_field() ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">회원가입</div>

        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-16 mg-b-10">회원정보입력</h6>
        <p class="mg-b-30 tx-gray-600">회원가입에 필요한 정보를 입력해주세요.</p>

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

        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">로그인 정보</h6>
        <div class="row">
            <label class="col-sm-3 form-control-label">아이디 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="text" class="form-control" placeholder="6자 ~ 15자 영문과 숫자를 조합 (공백 및 특수문자 금지)" name="username" inputmode="text" autocomplete="username" value="<?= old('username') ?>" required data-parsley-required-message="아이디를 입력해 주세요.">
            </div>
            <div class="col-sm-3 mg-t-10 mg-sm-t-0">
                <button type="button" class="btn btn-info btn-block" id="checkDuplicateBtn">중복 확인</button>
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">비밀번호 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0 overlay">
                <input type="password" class="form-control" placeholder="8자 이상·최대 16자 영문·숫자·특수문자 중 3개 이상" id="floatingPasswordInput" name="password" required data-parsley-required-message="비밀번호를 입력해 주세요.">
                <div class="input-group-append">
                    <span class="input-group-text" id="togglePassword">
                        <i class="fa fa-eye-slash fa-lg" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="row mg-t-20 mg-b-30">
            <label class="col-sm-3 form-control-label">비밀번호 확인 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0 overlay">
                <input type="password" class="form-control" placeholder="비밀번호를 한번 더 입력해 주세요." id="floatingPasswordConfirmInput" name="password_confirm" required data-parsley-required-message="비밀번호 확인을 입력해 주세요.">
                <div class="input-group-append">
                    <span class="input-group-text" id="togglePasswordConfirm">
                        <i class="fa fa-eye-slash fa-lg" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>
        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">회원 정보</h6>
        <div class="row">
            <label class="col-sm-3 form-control-label">회원유형 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <div class="row mg-t-10">
                    <div class="col-lg-4">
                        <label class="rdiobox">
                            <input name="rdio" type="radio">
                            <span>개인사업자</span>
                        </label>
                    </div>
                    <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                        <label class="rdiobox">
                            <input name="rdio" type="radio">
                            <span>법인사업자</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">상호/법인명 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="text" class="form-control" placeholder="상호/법인명을 입력해 주세요." name="business_name" inputmode="text" value="<?= old('business_name') ?>" required data-parsley-required-message="상호/법인명을 입력해 주세요.">
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">사업자등록번호</label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="number" class="form-control" placeholder="숫자만 입력해 주세요." name="business_number" inputmode="numeric" value="<?= old('business_number') ?>">
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">사업자등록증 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <label class="custom-file">
                    <input type="file" id="business_file" class="custom-file-input">
                    <span class="custom-file-control custom-file-control-info"></span>
                </label>
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">대표자명 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="text" class="form-control" placeholder="대표자명을 입력해 주세요." name="representative_name" inputmode="text" value="<?= old('representative_name') ?>" required data-parsley-required-message="대표자명을 입력해 주세요.">
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">휴대폰 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="tel" class="form-control" placeholder="숫자만 입력해 주세요." name="mobile_number" inputmode="tel" value="<?= old('mobile_number') ?>" required data-parsley-required-message="휴대폰 번호를 입력해 주세요.">
            </div>
        </div>
        <div class="row mg-t-20">
            <label class="col-sm-3 form-control-label">이메일 <span class="tx-danger">*</span></label>
            <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                <input type="email" class="form-control" placeholder="이메일을 입력해 주세요." name="email" inputmode="email" autocomplete="email" value="<?= old('email') ?>" required data-parsley-required-message="이메일을 입력해 주세요.">
            </div>
        </div>

        <h6 class="tx-gray-800 tx-bold tx-14 mg-t-30 mg-b-10"><span id="addStaff">담당자 정보 추가하기 +</span></h6>
        <div>
            <div class="row mg-t-20">
                <label class="col-sm-3 form-control-label">담당자명</label>
                <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                    <input type="text" class="form-control" placeholder="담당자명을 입력해 주세요." name="manager_name" inputmode="text">
                </div>
            </div>
            <div class="row mg-t-20">
                <label class="col-sm-3 form-control-label">휴대폰</label>
                <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                    <input type="tel" class="form-control" placeholder="숫자만 입력해 주세요." name="mobile_number" inputmode="tel">
                </div>
            </div>
            <div class="row mg-t-20">
                <label class="col-sm-3 form-control-label">이메일</label>
                <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                    <input type="email" class="form-control" placeholder="이메일을 입력해 주세요." name="email" inputmode="email" autocomplete="email">
                </div>
            </div>
            <div class="row mg-t-10">
                <label class="col-sm-3 form-control-label"></label>
                <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                    <span class="text-danger">담당자 삭제</span>
                </div>
            </div>
        </div>

        <div class="row mg-t-20 mg-b-30">
            <div class="col-sm-12 mg-t-10 mg-sm-t-0">
                <label class="ckbox">
                <input type="checkbox" checked=""><span class="tx-gray-800 tx-bold">약관 전체 동의하기</span>
                </label>
            </div>
            <div class="col-sm-12 mg-t-10 mg-sm-t-0">
                <label class="ckbox">
                <input type="checkbox" checked=""><span>서비스 이용 약관 (필수)</span>
                </label>
            </div>
            <div class="col-sm-12 mg-t-10 mg-sm-t-0">
                <label class="ckbox">
                <input type="checkbox" checked=""><span>개인정보 수집 및 이용 (필수)</span>
                </label>
            </div>
            <div class="col-sm-12 mg-t-10 mg-sm-t-0">
                <label class="ckbox">
                <input type="checkbox" checked=""><span>개인정보 제 3자 제공 동의 (필수)</span>
                </label>
            </div>
            <div class="col-sm-12 mg-t-10 mg-sm-t-0">
                <label class="ckbox">
                <input type="checkbox" checked=""><span>마케팅 활용 동의 및 광고 수신 동의 (선택)</span>
                </label>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-info wd-200">가입 신청하기</button>
        </div>

        </form>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/register.js'); ?>"></script>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
