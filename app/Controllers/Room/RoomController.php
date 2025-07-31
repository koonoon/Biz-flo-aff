<?php

namespace App\Controllers\Room;

use App\Controllers\BaseController;
use App\Models\RoomModel;
use CodeIgniter\Shield\Models\UserModel;
use function auth;

class RoomController extends BaseController
{
    public function create()
    {
        $roomModel = new RoomModel();
        $userId = auth()->user()->id ?? null;

        if (!$userId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '로그인 정보가 없습니다.',
                'token' => csrf_hash()
            ]);
        }
        
        $data = [
            'room_number'   => $this->request->getPost('room_number'),
            'room_type'     => $this->request->getPost('room_type'),
            'room_capacity' => $this->request->getPost('room_capacity'),
            'room_status'   => 'E',
            'user_id'       => $userId,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if ($roomModel->insert($data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash() 
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $roomModel->errors(),
                'token'  => csrf_hash() 
            ]);
        }
    }

    public function list()
    {
        $model = new RoomModel();
        $userId = auth()->user()->id ?? null;

        if (!$userId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '로그인 정보가 없습니다.',
            ]);
        }

        $rooms = $model
            ->where('user_id', $userId) 
            ->where('deleted_at IS NULL')
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rooms,
        ]);
    }

    public function update($id)
    {
        $request = service('request');
        $model = new RoomModel();
        $userId = auth()->user()->id ?? null;

        $room = $model->where('id', $id)->where('user_id', $userId)->first();

        if (!$room) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '수정할 수 없습니다. 본인 소유가 아닙니다.',
                'token' => csrf_hash()
            ]);
        }

        $data = [
            'room_number'   => $request->getPost('room_number'),
            'room_type'     => $request->getPost('room_type'),
            'room_capacity' => $request->getPost('room_capacity'),
        ];

        if ($model->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'token' => csrf_hash()
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => '수정 실패',
            'token' => csrf_hash()
        ]);
    }


    public function delete($id)
    {
        $model = new RoomModel();
        $userId = auth()->user()->id ?? null;

        $room = $model->where('id', $id)->where('user_id', $userId)->first();

        if (!$room) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '삭제할 수 없습니다. 본인 소유가 아닙니다.',
                'token'  => csrf_hash()
            ]);
        }

        if ($room['room_status'] === 'F') {
            return $this->response->setJSON([
                'status' => 'blocked',
                'message' => '입주 중인 룸은 삭제할 수 없습니다.',
                'token'  => csrf_hash()
            ]);
        }

        if ($model->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash()
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => '삭제 실패',
            'token'  => csrf_hash()
        ]);
    }

}
