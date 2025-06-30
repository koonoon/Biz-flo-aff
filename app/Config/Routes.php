<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//  회원 관련 Shield 라우트(제외할 라우트 추가)
// service('auth')->routes($routes);
// service('auth')->routes($routes, ['except' => ['login', 'register']]);

$routes->get('/', 'HomeController::index');

// ----------------------------------------------------------------------------
// Shield 패키지중 필요한 것만 정의(나머지 사용안할때)
// ----------------------------------------------------------------------------
$routes->get('login', '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');
$routes->get('register', '\App\Controllers\Auth\RegisterController::registerView');
$routes->post('register', '\App\Controllers\Auth\RegisterController::registerAction');
$routes->get('logout', '\App\Controllers\Auth\LoginController::logoutAction');
// ----------------------------------------------------------------------------

// 404 페이지 설정
$routes->set404Override(function() {
    return view('errors/error_404');  // 404 페이지가 필요할 때 이 뷰를 사용
});
