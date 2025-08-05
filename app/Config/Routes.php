<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//  회원 관련 Shield 라우트(제외할 라우트 추가)
// service('auth')->routes($routes);
// service('auth')->routes($routes, ['except' => ['login', 'register']]);

//대시보드
$routes->get('/', 'DashboardController::index');

//대시보드 연장계약
$routes->get('dashboard/extend-count', 'DashboardController::extendCount');

// ----------------------------------------------------------------------------
// Shield 패키지중 필요한 것만 정의(나머지 사용안할때)
// ----------------------------------------------------------------------------
// 로그인, 회원가입, 로그아웃
$routes->get('login', '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');
$routes->get('register', '\App\Controllers\Auth\RegisterController::registerView');
$routes->post('register', '\App\Controllers\Auth\RegisterController::registerAction');
$routes->get('logout', '\App\Controllers\Auth\LoginController::logoutAction');
// ----------------------------------------------------------------------------

// 아이디 찾기
$routes->get('findusername', '\App\Controllers\Auth\FindController::findUsernameView');
$routes->post('findusername', '\App\Controllers\Auth\FindController::findUsernameAction');
// 비밀번호 찾기
$routes->get('findpassword', '\App\Controllers\Auth\FindController::findPasswordView');
$routes->post('findpassword', '\App\Controllers\Auth\FindController::findPasswordAction');
$routes->post('auth/send-verify-number', '\App\Controllers\Auth\FindController::sendVerifyNumber'); // 인증번호 받기
$routes->get('auth/clear-verify-number', '\App\Controllers\Auth\FindController::clearVerifyNumber'); // 인증번호 폐기
$routes->post('auth/check-verify-number', '\App\Controllers\Auth\FindController::checkVerifyNumber'); // 인증번호 검증
// 비밀번호 재설정
$routes->get('resetpassword', '\App\Controllers\Auth\FindController::resetPasswordView');
$routes->post('resetpassword', '\App\Controllers\Auth\FindController::resetPasswordAction');
// 아이디 중복 확인
$routes->post('auth/check-duplicate-username', '\App\Controllers\Auth\RegisterController::checkDuplicateUsername');
// 이용약관, 개인정보 수집 및 이용, 개인정보 제3자 제공, 마케팅활용 내용 가져오기
$routes->get('auth/terms/(:segment)', '\App\Controllers\Auth\RegisterController::getTerms/$1');

$routes->get('register/complete', '\App\Controllers\Auth\RegisterController::RegisterComplete');

//비상주 업체 관리
$routes->get('company/virtual', 'Company\CompanyController::virtual');
//비상주 업체 등록 모달
$routes->get('company/register-modal', 'Company\CompanyController::registerModal');
//비상주 업체 신규 등록
$routes->post('/company/store', 'Company\CompanyController::store');
//비상주 업체 상세보기
$routes->get('company/detail/(:num)', 'Company\CompanyController::detail/$1');
//비상주 업체 수정
$routes->get('company/edit/(:num)', 'Company\CompanyController::edit/$1');
$routes->post('company/update/(:num)', 'Company\CompanyController::update/$1');
//계약서 수정
$routes->post('contract/update/(:any)', 'Contract\ContractController::update/$1');

//계약서 등록 (비상주상세페이지 계약연장버튼)
$routes->post('/contract/register', 'Contract\ContractController::register');

$routes->get('contract/get/(:segment)', 'Contract\ContractController::get/$1');

//업체상세 계약부분 필터
$routes->get('company/getFilteredContracts/(:num)', 'Company\CompanyController::getFilteredContracts/$1');

//계약 종료
$routes->post('contract/end', 'Contract\ContractController::end');

// 종료 업체 관리
$routes->get('company/terminated', 'Company\CompanyController::terminatedList');

// 종료 업체 관리 - 메모 수정
$routes->get('company/getMemoModal', 'Company\CompanyController::getMemoModal');
$routes->post('company/updateMemo', 'Company\CompanyController::updateMemo');

//상주 업체 목록
$routes->get('company/reside', 'Company\CompanyController::reside');
//룸세팅 
$routes->post('room/create', 'Room\RoomController::create');
//등록된 룸 목록
$routes->get('room/list', 'Room\RoomController::list');
//룸 정보 수정
$routes->post('room/update/(:num)', 'Room\RoomController::update/$1');
//룸 삭제
$routes->post('room/delete/(:num)', 'Room\RoomController::delete/$1');
//상주업체 신규 등록 모달
$routes->get('company/reside-modal', 'Company\CompanyController::resideModal');
//상주업체 등록
$routes->post('company/reg_reside', 'Company\CompanyController::storeReside');
//상주업체 상세
$routes->get('company/reside-detail/(:num)', 'Company\CompanyController::resideDetail/$1');
//상주업체 수정
$routes->post('company/reside-update/(:num)', 'Company\CompanyController::resideUpdate/$1');
//상주업체 계약추가 모달
$routes->post('contract/register', 'Contract\ContractController::register');
//상주업체 검색
$routes->get('company/reside', 'Company\CompanyController::reside');

//연장업체 관리
$routes->get('company/extension', 'Company\CompanyController::extension');
//연장 업체 만료 설정
$routes->get('extension', 'Company\ExtensionCompanyController::index');
//연장 업체 메모 수정
$routes->post('company/updatextensionMemo/(:num)', 'Company\CompanyController::updatextensionMemo/$1');

// 미수 업체 관리
$routes->get('company/receivable', 'Company\CompanyController::receivableList');

// 엑셀 업로드
$routes->post('company/excel-upload', 'Company\CompanyController::excelUpload');
// 엑셀 양식 다운로드
$routes->get('company/template', 'Company\\CompanyController::downloadTemplate');

// ----------------------------------------------------------------------------

// ----------------------------------------------------------------------------
// 404 페이지 설정
// ----------------------------------------------------------------------------
$routes->set404Override(function () {
    return view('errors/error_404');  // 404 페이지가 필요할 때 이 뷰를 사용
});
// ----------------------------------------------------------------------------