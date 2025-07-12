<?php
namespace App\Controller;

class UserController {
    public function create(array $data): array {
        $name = $data['name'] ?? 'unknown';
        return [
            'status' => 'success',
            'message' => "User $name created"
        ];
    }
}
