<?php

namespace App\Controller;

use Ratchet\ConnectionInterface;
use App\Handler\WebSocketHandler;

class AuthController
{
    protected \PDO $pdo;
    public WebSocketHandler $ws;
    protected ConnectionInterface $conn;


    public function __construct()
    {
        $this->pdo = require __DIR__ . '/../../database/db.php';
    }

    public function login(array $data): array
    {
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($username) || empty($password)) {
            return [
                'status' => 'error',
                'message' => 'Username or password is required'
            ];
        }

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return [
                'status' => 'success',
                'message' => 'Login successful',
                'token' => base64_encode($user['username'] . '|' . time())
            ];
        }

        return [
            'status' => 'fail',
            'message' => 'Invalid credentials'
        ];
    }

    public function verify(array $data): array
    {
        $token = $data['token'] ?? '';

        if (!$token) {
            return [
                'status' => 'error',
                'message' => 'Token is required'
            ];
        }

        $decoded = base64_decode($token);
        if (!$decoded || strpos($decoded, '|') === false) {
            return [
                'status' => 'fail',
                'message' => 'Invalid token format'
            ];
        }

        [$username, $timestamp] = explode('|', $decoded, 2);

        // Token expiry check: 24 hours = 86400 seconds
        if ((time() - (int)$timestamp) > 86400) {
            return [
                'status' => 'fail',
                'message' => 'Token expired'
            ];
        }

        // Check DB for user
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user) {
            // ✅ Store session data in WebSocket
            $this->ws->set($this->conn, 'verified', true);
            $this->ws->set($this->conn, '_user', [
                'id' => $user['id'],
                'username' => $user['username']
            ]);

            return [
                'status' => 'success',
                'message' => 'Token is valid',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username']
                ]
            ];
        }

        return [
            'status' => 'fail',
            'message' => 'User not found for token'
        ];
    }
}
