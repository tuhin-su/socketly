<?php
namespace Handlers;

use core\Handler;

class UserHandler extends Handler {
    public function login($data) {
        return [
            'message' => 'Login success',
            'user' => $data['email'] ?? 'unknown'
        ];
    }
}
