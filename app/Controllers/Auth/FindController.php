<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

class FindController extends BaseController
{
    /**
     * 아이디 찾기
     */
    public function findUsernameView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '아이디 찾기',
        ];
        return view('auth/findusername', $data);
    }

    /**
     * 아이디 찾기 처리
     */
    public function findUsernameAction(): RedirectResponse
    {
        $user_id = $this->request->getPost('user_id');
        $is_partner = $this->request->getPost('is_partner');
        $partner_type = $this->request->getPost('partner_type');

        $check_data = [
            'user_id' => $user_id,
            'is_partner' => $is_partner,
            'partner_type' => $partner_type,
        ];

        // validation 체크
        $rules = [
            'user_id'     => 'required|greater_than[0]|integer',  // user_id는 필수, 0보다 큰 정수
            'is_partner'   => 'required|in_list[0,1]',             // is_partner는 필수, 0 또는 1만 허용
            'partner_type'   => 'permit_empty|in_list[B,P]',             // B 또는 P만 허용
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            $validation_errors = $this->validator->getErrors();
            $data = [
                'error' => $validation_errors,
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        if($is_partner == 1 && empty($partner_type)) {
            // 파트너 타입이 비어있을 경우 오류 메시지 반환
            $data = [
                'error' => ['partner_type' => '파트너 타입을 선택해주세요.'],
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
        if($is_partner == 0) {
            $partner_type = ''; // 파트너 타입을 비워줌
        }

        // 서비스에서 파트너 권한 설정
        // $result = $this->userService->setUserPartnerPermission($user_id, $is_partner, $partner_type);
        $result['csrf_token'] = csrf_hash();  // 새로운 CSRF 토큰

        // JSON 형식으로 반환
        return $this->response->setJSON($result);
    }

    /**
     * 비밀번호 찾기
     */
    public function findPasswordView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '비밀번호 찾기',
        ];
        return view('auth/findpassword', $data);
    }

    /**
     * 비밀번호 찾기 처리
     */
    public function findPasswordAction(): RedirectResponse
    {
        $user_id = $this->request->getPost('user_id');
        $is_partner = $this->request->getPost('is_partner');
        $partner_type = $this->request->getPost('partner_type');

        $check_data = [
            'user_id' => $user_id,
            'is_partner' => $is_partner,
            'partner_type' => $partner_type,
        ];

        // validation 체크
        $rules = [
            'user_id'     => 'required|greater_than[0]|integer',  // user_id는 필수, 0보다 큰 정수
            'is_partner'   => 'required|in_list[0,1]',             // is_partner는 필수, 0 또는 1만 허용
            'partner_type'   => 'permit_empty|in_list[B,P]',             // B 또는 P만 허용
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            $validation_errors = $this->validator->getErrors();
            $data = [
                'error' => $validation_errors,
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        if($is_partner == 1 && empty($partner_type)) {
            // 파트너 타입이 비어있을 경우 오류 메시지 반환
            $data = [
                'error' => ['partner_type' => '파트너 타입을 선택해주세요.'],
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
        if($is_partner == 0) {
            $partner_type = ''; // 파트너 타입을 비워줌
        }

        // 서비스에서 파트너 권한 설정
        // $result = $this->userService->setUserPartnerPermission($user_id, $is_partner, $partner_type);
        $result['csrf_token'] = csrf_hash();  // 새로운 CSRF 토큰

        // JSON 형식으로 반환
        return $this->response->setJSON($result);
    }
    
    /**
     * 비밀번호 재설정
     */
    public function resetPasswordView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        // 뷰에 데이터 전달
        $data = [
            'title' => '비밀번호 재설정',
        ];
        return view('auth/resetpassword', $data);
    }

    /**
     * 비밀번호 재설정 처리
     */
    public function resetPasswordAction(): RedirectResponse
    {
        $user_id = $this->request->getPost('user_id');
        $is_partner = $this->request->getPost('is_partner');
        $partner_type = $this->request->getPost('partner_type');

        $check_data = [
            'user_id' => $user_id,
            'is_partner' => $is_partner,
            'partner_type' => $partner_type,
        ];

        // validation 체크
        $rules = [
            'user_id'     => 'required|greater_than[0]|integer',  // user_id는 필수, 0보다 큰 정수
            'is_partner'   => 'required|in_list[0,1]',             // is_partner는 필수, 0 또는 1만 허용
            'partner_type'   => 'permit_empty|in_list[B,P]',             // B 또는 P만 허용
        ];
        if (! $this->validateData($check_data, $rules)) {
            // 검증 실패 시 오류 메시지 반환
            $validation_errors = $this->validator->getErrors();
            $data = [
                'error' => $validation_errors,
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }

        if($is_partner == 1 && empty($partner_type)) {
            // 파트너 타입이 비어있을 경우 오류 메시지 반환
            $data = [
                'error' => ['partner_type' => '파트너 타입을 선택해주세요.'],
                'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
            ];
            // JSON 형식으로 반환
            return $this->response->setJSON($data);
        }
        if($is_partner == 0) {
            $partner_type = ''; // 파트너 타입을 비워줌
        }

        // 서비스에서 파트너 권한 설정
        // $result = $this->userService->setUserPartnerPermission($user_id, $is_partner, $partner_type);
        $result['csrf_token'] = csrf_hash();  // 새로운 CSRF 토큰

        // JSON 형식으로 반환
        return $this->response->setJSON($result);
    }
}
