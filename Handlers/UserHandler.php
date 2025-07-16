<?php

namespace Handlers;

use core\Handler;
use core\DB;
use models\User;

class UserHandler extends Handler
{
    // Publicly accessible methods (no authentication required)
    public static array $public = ['login'];

    public function __construct($conn)
    {
        parent::__construct($conn);
        DB::init();
    }

    public function login(string $email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return ['error' => 'User not found'];
        }

        // Set session values
        $this->setSession('_authenticated', true);
        $this->setSession('user', [
            'id' => $user->id,
            'email' => $user->email
        ]);

        // Notify user
        $this->send([
            'type' => 'user_login',
            'message' => 'Login success',
            'user' => $user
        ]);

        return [
            'message' => 'Login success',
            'user' => $user,
        ];
    }

    public function logout()
    {
        $this->setSession('_authenticated', false);
        $this->setSession('user', null);

        $this->send([
            'type' => 'user_logout',
            'message' => 'Logout success'
        ]);

        return ['message' => 'Logged out successfully'];
    }

    public function create(string $name, string $email)
    {
        $existing = User::where('email', $email)->first();
        if ($existing) {
            return ['error' => 'User with this email already exists'];
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
        ]);

        $this->sendOther([
            'type' => 'user_created',
            'user' => $user,
        ]);

        $this->send([
            'type' => 'user_created_confirm',
            'message' => 'User created successfully',
            'user' => $user,
        ]);

        return [
            'message' => 'User created successfully',
            'user' => $user,
        ];
    }

    public function getAll()
    {
        $users = User::all();

        $this->send([
            'type' => 'all_users',
            'users' => $users
        ]);

        return $users;
    }

    public function get(int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return ['error' => 'User not found'];
        }

        $this->send([
            'type' => 'user_details',
            'user' => $user
        ]);

        return $user;
    }

    public function update(int $id, string $name, string $email)
    {
        $user = User::find($id);

        if (!$user) {
            return ['error' => 'User not found'];
        }

        if ($name !== null) $user->name = $name;
        if ($email !== null) $user->email = $email;
        $user->save();

        $this->send([
            'type' => 'user_updated',
            'user' => $user
        ]);

        $this->sendOther([
            'type' => 'user_updated_broadcast',
            'user' => $user
        ]);

        return [
            'message' => 'User updated successfully',
            'user' => $user
        ];
    }

    public function delete(int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return ['error' => 'User not found'];
        }

        $user->delete();

        $this->send([
            'type' => 'user_deleted',
            'message' => 'User deleted successfully',
            'user_id' => $id
        ]);

        $this->sendOther([
            'type' => 'user_deleted_broadcast',
            'user_id' => $id
        ]);

        return ['message' => 'User deleted successfully'];
    }
}
