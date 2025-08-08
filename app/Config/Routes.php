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
    $routes->get('company/virtual', 'Company\CompanyController::virtual');
    $routes->get('company/register-modal', 'Company\CompanyController::registerModal');
    $routes->post('company/store', 'Company\CompanyController::store');        // 슬래시 제거 통일
    $routes->get('company/detail/(:num)', 'Company\CompanyController::detail/$1');
    $routes->get('company/edit/(:num)', 'Company\CompanyController::edit/$1');
    $routes->post('company/update/(:num)', 'Company\CompanyController::update/$1');

    // 계약
    $routes->post('contract/update/(:any)', 'Contract\ContractController::update/$1');
    $routes->post('contract/register', 'Contract\ContractController::register'); // ✅ 중복 정의 제거(아래 동일 라우트 삭제)
    $routes->get('contract/get/(:segment)', 'Contract\ContractController::get/$1');
    $routes->post('contract/end', 'Contract\ContractController::end');

    // 업체 상세 계약 필터
    $routes->get('company/getFilteredContracts/(:num)', 'Company\CompanyController::getFilteredContracts/$1');

    // 종료 업체
    $routes->get('company/terminated', 'Company\CompanyController::terminatedList');
    $routes->get('company/getMemoModal', 'Company\CompanyController::getMemoModal');
    $routes->post('company/updateMemo', 'Company\CompanyController::updateMemo');

    // 상주 업체
    $routes->get('company/reside', 'Company\CompanyController::reside');               // ✅ 중복 라우트 제거(아래 동일 정의 삭제)
    $routes->get('company/reside-modal', 'Company\CompanyController::resideModal');
    $routes->post('company/reg_reside', 'Company\CompanyController::storeReside');
    $routes->get('company/reside-detail/(:num)', 'Company\CompanyController::resideDetail/$1');
    $routes->post('company/reside-update/(:num)', 'Company\CompanyController::resideUpdate/$1');

    // 룸
    $routes->post('room/create', 'Room\RoomController::create');
    $routes->get('room/list', 'Room\RoomController::list');
    $routes->post('room/update/(:num)', 'Room\RoomController::update/$1');
    $routes->post('room/delete/(:num)', 'Room\RoomController::delete/$1');

    // 연장 업체
    $routes->get('company/extension', 'Company\CompanyController::extension');
    $routes->get('extension', 'Company\ExtensionCompanyController::index');
    $routes->post('company/updatextensionMemo/(:num)', 'Company\CompanyController::updatextensionMemo/$1');

    // 미수 업체
    $routes->get('company/receivable', 'Company\CompanyController::receivableList');

    // 엑셀
    $routes->post('company/excel-upload', 'Company\CompanyController::excelUpload');
    $routes->get('company/template', 'Company\CompanyController::downloadTemplate');

    // 상주 엑셀
    $routes->post('company/excel-upload-reside', 'Company\CompanyController::excelUploadReside');
});

// 404
$routes->set404Override(static function () {
    return view('errors/error_404');
});
