<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\UserDetailsModel;
use App\Models\AuthIdentitiesModel;

class UserService
{
    protected $userModel;
    protected $userDetailsModel;
    protected $authIdentitiesModel;

    public function __construct()
    {
        // UserModel 인스턴스를 생성
        $this->userModel = new UserModel();
        $this->userDetailsModel = new UserDetailsModel();
        $this->authIdentitiesModel = new AuthIdentitiesModel();
    }

    // 아이디 중복 체크 메소드
    public function checkDuplicateUsername(string $username): array
    {
        return $this->userModel->checkDuplicateUsername($username);
    }
    
    // 회원가입 신청 처리 메소드
    public function setUser($updatedFields)
    {
        $res = $this->userModel->setUser($updatedFields);
        if($res === false) {
            $ret_data = [
                'result' => false,
                'message' => '회원가입 신청 저장에 실패했습니다.',
            ];
            return $ret_data;
        }
        $ret_data = [
            'result' => 'ok',
            'message' => '회원가입 신청 저장에 성공하였습니다.',
        ];
        return $ret_data;
    }

    // 승인된 아이디 체크 메소드
    public function checkApproval($username): array
    {
        return $this->userDetailsModel->checkApproval($username);
    }

    // 아이디 찾기 메소드
    public function getUsernameByInfo(string $representative_name, string $mobile_number): array
    {
        $username = $this->authIdentitiesModel->getUsernameByInfo($representative_name, $mobile_number);
        if($username) {
            // username 끝자리 2개 * 처리
            $username = substr($username, 0, -2) . '**';
            return [
                'exists' => true,
                'username' => $username,
            ];
        } else {
            return [
                'exists' => false,
            ];
        }
    }
}
