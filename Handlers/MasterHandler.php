<?php
namespace Handlers;

use core\Handler;

class MasterHandler extends Handler {
    public function login($data) {
        return [
            'message' => 'Login success',
            'user' => $data['email'] ?? 'unknown'
        ];
    }
}
