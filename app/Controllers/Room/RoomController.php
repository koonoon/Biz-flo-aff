<?php

namespace App\Controllers\Room;

use App\Controllers\BaseController;
use App\Models\RoomModel;

class RoomController extends BaseController
{
    public function create()
    {
        $roomModel = new RoomModel();

        $data = [
            'room_number'   => $this->request->getPost('room_number'),
            'room_type'     => $this->request->getPost('room_type'),
            'room_capacity' => $this->request->getPost('room_capacity'),
            'room_status'   => 'E',
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if ($roomModel->insert($data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash() // ✅ 추가
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $roomModel->errors(),
                'token'  => csrf_hash() // ✅ 에러 시에도 갱신
            ]);
        }
    }

    public function list()
    {
        $model = new \App\Models\RoomModel();
        $rooms = $model->where('deleted_at IS NULL')->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rooms,
        ]);
    }

    public function update($id)
    {
        $request = service('request');
        $model = new \App\Models\RoomModel();

        $data = [
            'room_number'   => $request->getPost('room_number'),
            'room_type'     => $request->getPost('room_type'),
            'room_capacity' => $request->getPost('room_capacity'),
        ];

        if ($model->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash() // ✅ 추가
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => '수정 실패',
            'token'  => csrf_hash() // ✅ 에러 시에도 갱신
        ]);
    }

    public function delete($id)
    {
        $model = new RoomModel();
        $room = $model->find($id);

        if (!$room) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '룸을 찾을 수 없습니다.',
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
                'token'  => csrf_hash() // ✅ 성공 시도 추가
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => '삭제 실패',
            'token'  => csrf_hash()
        ]);
    }
}
