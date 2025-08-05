<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 기본 진입: 로그인 페이지
$routes->get('/', '\App\Controllers\Auth\LoginController::loginView');

// ───────── 게스트(비인증) 영역 ─────────
$routes->get('login',    '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login',   '\App\Controllers\Auth\LoginController::loginAction');
$routes->get('register', '\App\Controllers\Auth\RegisterController::registerView');
$routes->post('register','\App\Controllers\Auth\RegisterController::registerAction');
$routes->get('logout',   '\App\Controllers\Auth\LoginController::logoutAction');

$routes->get('findusername', '\App\Controllers\Auth\FindController::findUsernameView');
$routes->post('findusername','\App\Controllers\Auth\FindController::findUsernameAction');
$routes->get('findpassword', '\App\Controllers\Auth\FindController::findPasswordView');
$routes->post('findpassword','\App\Controllers\Auth\FindController::findPasswordAction');
$routes->post('auth/send-verify-number',  '\App\Controllers\Auth\FindController::sendVerifyNumber');
$routes->get('auth/clear-verify-number',  '\App\Controllers\Auth\FindController::clearVerifyNumber');
$routes->post('auth/check-verify-number', '\App\Controllers\Auth\FindController::checkVerifyNumber');
$routes->get('resetpassword',  '\App\Controllers\Auth\FindController::resetPasswordView');
$routes->post('resetpassword', '\App\Controllers\Auth\FindController::resetPasswordAction');
$routes->post('auth/check-duplicate-username', '\App\Controllers\Auth\RegisterController::checkDuplicateUsername');
$routes->get('auth/terms/(:segment)', '\App\Controllers\Auth\RegisterController::getTerms/$1');
$routes->get('register/complete', '\App\Controllers\Auth\RegisterController::RegisterComplete');

// ───────── 인증 필요한 보호 영역 ─────────
$routes->group('', ['filter' => 'session'], static function ($routes) {
    // 대시보드
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('dashboard/extend-count', 'DashboardController::extendCount');

    // 비상주 업체
    $routes->get('company/virtual', 'company\CompanyController::virtual');
    $routes->get('company/register-modal', 'company\CompanyController::registerModal');
    $routes->post('company/store', 'company\CompanyController::store');        // 슬래시 제거 통일
    $routes->get('company/detail/(:num)', 'company\CompanyController::detail/$1');
    $routes->get('company/edit/(:num)', 'company\CompanyController::edit/$1');
    $routes->post('company/update/(:num)', 'company\CompanyController::update/$1');

    // 계약
    $routes->post('contract/update/(:any)', 'Contract\ContractController::update/$1');
    $routes->post('contract/register', 'Contract\ContractController::register'); // ✅ 중복 정의 제거(아래 동일 라우트 삭제)
    $routes->get('contract/get/(:segment)', 'Contract\ContractController::get/$1');
    $routes->post('contract/end', 'Contract\ContractController::end');

    // 업체 상세 계약 필터
    $routes->get('company/getFilteredContracts/(:num)', 'company\CompanyController::getFilteredContracts/$1');

    // 종료 업체
    $routes->get('company/terminated', 'company\CompanyController::terminatedList');
    $routes->get('company/getMemoModal', 'company\CompanyController::getMemoModal');
    $routes->post('company/updateMemo', 'company\CompanyController::updateMemo');

    // 상주 업체
    $routes->get('company/reside', 'company\CompanyController::reside');               // ✅ 중복 라우트 제거(아래 동일 정의 삭제)
    $routes->get('company/reside-modal', 'company\CompanyController::resideModal');
    $routes->post('company/reg_reside', 'company\CompanyController::storeReside');
    $routes->get('company/reside-detail/(:num)', 'company\CompanyController::resideDetail/$1');
    $routes->post('company/reside-update/(:num)', 'company\CompanyController::resideUpdate/$1');

    // 룸
    $routes->post('room/create', 'Room\RoomController::create');
    $routes->get('room/list', 'Room\RoomController::list');
    $routes->post('room/update/(:num)', 'Room\RoomController::update/$1');
    $routes->post('room/delete/(:num)', 'Room\RoomController::delete/$1');

    // 연장 업체
    $routes->get('company/extension', 'company\CompanyController::extension');
    $routes->get('extension', 'company\ExtensionCompanyController::index');
    $routes->post('company/updatextensionMemo/(:num)', 'company\CompanyController::updatextensionMemo/$1');

    // 미수 업체
    $routes->get('company/receivable', 'company\CompanyController::receivableList');

    // 엑셀
    $routes->post('company/excel-upload', 'company\CompanyController::excelUpload');
    $routes->get('company/template', 'company\CompanyController::downloadTemplate');

    // 상주 엑셀
    $routes->post('company/excel-upload-reside', 'company\CompanyController::excelUploadReside');
});

// 404
$routes->set404Override(static function () {
    return view('errors/error_404');
});
