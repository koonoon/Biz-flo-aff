<?php

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\RegisterController as BaseRegisterController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Exceptions\ValidationException;

use App\Services\EmailService;
use App\Services\PhoneAuthService;

use App\Models\UserDetailModel;
use App\Models\UserCountModel;

class RegisterController extends BaseRegisterController
{
    /**
     * Displays the registration form.
     *
     * @return RedirectResponse|string
     */
    public function registerView()
    {
        // 로그인 체크
        if (!auth()->loggedIn()) {
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // 관리자 로그인한 경우에만 추가 등록 가능
        $authenticator = auth('session')->getAuthenticator();

        // Check if the user belongs to the 'admin' group
        $user = $authenticator->getUser();
        if (! $user->inGroup('admin')) {
            auth()->logout();
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // Check if registration is allowed
        if (! setting('Auth.allowRegistration')) {
            return redirect()->back()->withInput()
                ->with('error', lang('Auth.registerDisabled'));
        }

        // /** @var Session $authenticator */
        // $authenticator = auth('session')->getAuthenticator();

        // // If an action has been defined, start it up.
        // if ($authenticator->hasAction()) {
        //     return redirect()->route('auth-action-show');
        // }

        return $this->view(setting('Auth.views')['register']);
    }

    /**
     * Attempts to register the user.
     */
    public function registerAction(): RedirectResponse
    {
        // 로그인 체크
        if (!auth()->loggedIn()) {
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // 관리자 로그인한 경우에만 추가 등록 가능
        $authenticator = auth('session')->getAuthenticator();

        // Check if the user belongs to the 'admin' group
        $user = $authenticator->getUser();
        if (! $user->inGroup('admin')) {
            auth()->logout();
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // Check if registration is allowed
        if (! setting('Auth.allowRegistration')) {
            return redirect()->back()->withInput()
                ->with('error', lang('Auth.registerDisabled'));
        }

        $users = $this->getUserProvider();

        // Validate here first, since some things,
        // like the password, can only be validated properly here.
        $rules = $this->getValidationRules();

        if (! $this->validateData($this->request->getPost(), $rules, [], config('Auth')->DBGroup)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Save the user
        $allowedPostFields = array_keys($rules);
        $user              = $this->getUserEntity();
        $user->fill($this->request->getPost($allowedPostFields));

        // Workaround for email only registration/login
        if ($user->username === null) {
            $user->username = null;
        }

        // 트랜잭션 시작
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $users->save($user);

            // To get the complete user object with ID, we need to get from the database
            $user = $users->findById($users->getInsertID());

            // Add to default group
            // $users->addToDefaultGroup($user);

            // Add to 'admin' group
            $user->addGroup('admin');

            // Events::trigger('register', $user);

            // /** @var Session $authenticator */
            // $authenticator = auth('session')->getAuthenticator();

            // $authenticator->startLogin($user);

            // // If an action has been defined for register, start it up.
            // $hasAction = $authenticator->startUpAction('register', $user);
            // if ($hasAction) {
            //     return redirect()->route('auth-action-show');
            // }

            // // Set the user active
            // $user->activate();

            // $authenticator->completeLogin($user);

            // Add to user details table
            $userDetailModel = new UserDetailModel($db);
            $updatedFields = [
                'user_id' => $user->id,
                'nickname' => $this->request->getPost('username'),
                'email' => $this->request->getPost('email'),
                'phone' => '010-1234-5678',
            ];
            $res = $userDetailModel->setUserDetail(null, $updatedFields);
            if($res === false) {
                $db->transRollback(); // 트랜잭션 롤백
                return redirect()->back()->withInput()->with('error', '등록 중 오류가 발생했습니다');
            }

            // Add to user details table
            $userCountModel = new UserCountModel($db);
            $updatedFields = [
                'user_id' => $user->id,
            ];
            $res = $userCountModel->setUserCount(null, $updatedFields);
            if($res === false) {
                $db->transRollback(); // 트랜잭션 롤백
                return redirect()->back()->withInput()->with('error', '등록 중 오류가 발생했습니다');
            }

            $db->transCommit(); // 트랜잭션 커밋

            // Success!
            // return redirect()->to(config('Auth')->registerRedirect())
            //     ->with('message', lang('Auth.registerSuccess'));
            return redirect()->route('register')->with('message', '등록되었습니다.');
        } catch (ValidationException $e) {
            $db->transRollback(); // 트랜잭션 롤백

            // return redirect()->back()->withInput()->with('errors', $users->errors());
            return redirect()->back()->withInput()->with('error', '등록 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }

    /**
     * 파트너 회원 등록 액션
     */
    public function registerActionPartner()
    {
        // 로그인 체크
        if (!auth()->loggedIn()) {
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // 관리자 로그인한 경우에만 추가 등록 가능
        $authenticator = auth('session')->getAuthenticator();

        // Check if the user belongs to the 'admin' group
        $user = $authenticator->getUser();
        if (! $user->inGroup('admin')) {
            auth()->logout();
            return redirect()->route('login')->with('error', '접근할 수 있는 권한이 없습니다.');
        }

        // Check if registration is allowed
        if (! setting('Auth.allowRegistration')) {
            return redirect()->back()->withInput()
                ->with('error', lang('Auth.registerDisabled'));
        }

        $users = $this->getUserProvider();

        $partner_type = $this->request->getPost('partner_type');
        $nickname = $this->request->getPost('nickname');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $phone = $this->request->getPost('phone');
        $business_name = $this->request->getPost('business_name');
        $business_number = $this->request->getPost('business_number');

        $check_data = [
            'partner_type' => $partner_type,
            'nickname' => $nickname,
            'email' => $email,
            'password' => $password,
            'phone' => $phone,
            'business_name' => $business_name,
            'business_number' => $business_number,
        ];

        // validation 체크
        $rules = [
            'partner_type' => 'required|in_list[P,B]',  // 파트너 타입은 필수, P 또는 B만 허용
            // 'nickname' => 'required|is_unique[user_details.nickname,status,1]',  // 닉네임은 필수, 중복 체크
            // 'email' => 'required|valid_email|is_unique[user_details.email,status,1]',  // 이메일은 필수, 유효한 이메일 형식, 중복 체크
            'nickname' => 'required|string',  // 닉네임은 필수
            'email' => 'required|valid_email',  // 이메일은 필수, 유효한 이메일 형식
            'password' => 'required|min_length[8]|max_length[20]',  // 비밀번호는 필수, 8~20자
            'phone' => 'required|exact_length[13]|regex_match[/^01[0-9]-[0-9]{4}-[0-9]{4}$/]',  // 전화번호는 필수, 13자리, 정규식 체크
            'business_name' => 'permit_empty|string', // 문자열 허용, null 허용
            'business_number' => 'permit_empty|exact_length[12]|regex_match[/^[0-9]{3}-[0-9]{2}-[0-9]{5}$/]', // null 허용, 사업자번호 12자리 정규식 체크
        ];

        // partner_type 값이 B일 경우 추가 Validation Rule
        if ($partner_type === 'B') {
            $rules['business_name']   = 'required|string'; // 사업자명 필수
            $rules['business_number'] = 'required|exact_length[12]|regex_match[/^[0-9]{3}-[0-9]{2}-[0-9]{5}$/]'; // 사업자번호 필수
        }
        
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

        $ret_data = [
            'result' => false,
            'message' => '등록 중 오류가 발생했습니다.',
            'csrf_token' => csrf_hash(),  // 새로운 CSRF 토큰
        ];

        // 트랜잭션 시작
        $db = \Config\Database::connect();

        $userDetailModel = new UserDetailModel($db);

        // validation 중복 체크 안되는 문제로 따로 체크
        // 닉네임 중복 체크
        $is_unique_nickname = $userDetailModel->isUniqueNickname($nickname);
        if (!$is_unique_nickname) {
            $ret_data['message'] = '이미 사용중인 닉네임입니다.';
    
            // JSON 형식으로 반환
            return $this->response->setJSON($ret_data);
        }
        // 이메일 중복 체크
        $is_unique_email = $userDetailModel->isUniqueEmail($email);
        if (!$is_unique_email) {
            $ret_data['message'] = '이미 사용중인 이메일입니다.';
    
            // JSON 형식으로 반환
            return $this->response->setJSON($ret_data);
        }

        // Save the user
        $allowedPostFields = array_keys($rules);
        $user              = $this->getUserEntity();
        $userDatas = $this->request->getPost($allowedPostFields);
        $userDatas['username'] = $userDatas['nickname'];
        $user->fill($userDatas);

        $db->transBegin();

        try {
            $users->save($user);

            // To get the complete user object with ID, we need to get from the database
            $user = $users->findById($users->getInsertID());

            // Add to default group
            $users->addToDefaultGroup($user);

            // Add to user details table
            $updatedFields = [
                'user_id' => $user->id,
                'nickname' => $nickname,
                'email' => $email,
                'phone' => $phone,
                'business_name' => $business_name,
                'business_number' => $business_number,
                'partner_type' => $partner_type,
                'is_partner' => 1
            ];
            $res = $userDetailModel->setUserDetail(null, $updatedFields);
            if($res === false) {
                $db->transRollback(); // 트랜잭션 롤백
        
                // JSON 형식으로 반환
                return $this->response->setJSON($ret_data);
            }

            // Add to user details table
            $userCountModel = new UserCountModel($db);
            $updatedFields = [
                'user_id' => $user->id,
            ];
            $res = $userCountModel->setUserCount(null, $updatedFields);
            if($res === false) {
                $db->transRollback(); // 트랜잭션 롤백

                $ret_data['message'] = '등록 중 오류가 발생했습니다: 사용자 카운트 등록 실패';
        
                // JSON 형식으로 반환
                return $this->response->setJSON($ret_data);
            }

            $db->transCommit(); // 트랜잭션 커밋

            // 비밀번호 변경 링크 토큰 생성 저장
            $token = bin2hex(random_bytes(32)); // 토큰 생성
            $tempPasswordTokenModel = model('App\Models\TempPasswordTokenModel');
            $tempPasswordTokenModel->saveToken($user->id, $token);
            
            // 비밀번호 재설정 링크
            $resetLink = DOMAIN_FRONT . "/password/reset/{$token}";
            
            // 비밀번호 변경 이메일 전송
            $emailService = new EmailService();
            $resultSendEmail = $emailService->sendPasswordReset($email, $resetLink);

            if (isset($phone) && !empty($phone)) {
                // 문자 발송
                $phone = preg_replace('/[^0-9]/', '', $phone); // 전화번호에서 숫자만 추출
                
                $phoneAuthService = new PhoneAuthService();

                //$smsMsg = "[비즈럭키]\n회원가입 이메일로 비밀번호 변경 링크 전달했습니다.\n유효기간은 30분입니다.";
                $smsMsg = "비즈럭키 회원가입 비밀번호 변경 링크 전달 드립니다.\n\n{$resetLink}\n\n※ 본 링크는 보안을 위해 발송 시점으로부터 30분간만 유효합니다.";
                $smsResult = $phoneAuthService->sendSms($phone, $smsMsg, 'reset_link');
            }

            // Success!
            $ret_data['result'] = 'ok';
            $ret_data['message'] = '등록되었습니다.';
    
            // JSON 형식으로 반환
            return $this->response->setJSON($ret_data);
        } catch (ValidationException $e) {
            $db->transRollback(); // 트랜잭션 롤백

            $ret_data['message'] = '등록 중 오류가 발생했습니다: ' . $e->getMessage();
    
            // JSON 형식으로 반환
            return $this->response->setJSON($ret_data);
        } catch (\Exception $e) {
            $db->transRollback(); // 트랜잭션 롤백

            $ret_data['message'] = '등록 중 오류가 발생했습니다: ' . $e->getMessage();
    
            // JSON 형식으로 반환
            return $this->response->setJSON($ret_data);
        }
    }
}