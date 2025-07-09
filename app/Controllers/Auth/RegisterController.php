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
     * 회원가입
     */
    public function registerView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->loginRedirect());
        }

        return $this->view(setting('Auth.views')['register']);
    }

    /**
     * 회원가입 처리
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
}