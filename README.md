Here's the **updated and complete documentation** for your **PHP WebSocket Server Framework**, incorporating:

* 🔐 Authentication enforcement using `_authenticated`
* ✨ Automatic method injection using reflection
* ✅ Public command whitelisting via `public static $public`

---

# 📡 PHP WebSocket Server Framework Documentation

## ✅ Overview

This lightweight PHP WebSocket framework uses:

* 📦 Ratchet for WebSocket communication
* 🧠 Reflection for dynamic method invocation
* 🔐 Session-based authentication
* 🧱 Laravel-style handlers (like `user.login`)
* ⚡ Automatic required parameter validation
* 📤 Per-connection messaging and broadcasting

---

## 📁 Project Structure

```
/                     → Root folder
├── server.php        → Entry point
├── autoload.php      → Custom autoloader
├── vendor/           → Composer dependencies (via Composer)
├── core/
│   ├── WebSocketServer.php → Main server logic
│   └── Handler.php         → Abstract handler class
├── Handlers/
│   └── UserHandler.php     → User-related logic (login, create, etc.)
├── models/
│   └── User.php            → Eloquent model
```

---

## 💬 JSON Message Format

### 🔹 Client → Server

```json
{
  "cmd": "user.login",
  "data": {
    "email": "admin@example.com"
  }
}
```

### 🔹 Server → Client (success)

```json
{
  "success": true,
  "data": {
    "message": "Login successful",
    "user": {
      "id": 1,
      "email": "admin@example.com"
    }
  }
}
```

### 🔹 Server → Client (error)

```json
{
  "success": false,
  "error": "Authentication required to call 'user.getAll'"
}
```

---

## 📚 Writing a Handler

### 🔸 Structure

All handlers must extend `core\Handler`. You gain access to:

* `send()`, `sendOther()`, `sendByCondition()`
* `getSession()`, `setSession()`
* `$this->conn`, `$this->server`

### 🔸 Example: `Handlers/UserHandler.php`

```php
namespace Handlers;

use core\Handler;
use core\DB;
use models\User;

class UserHandler extends Handler
{
    public static array $public = ['login'];

    public function __construct($conn) {
        parent::__construct($conn);
        DB::init();
    }

    public function login(string $email) {
        $user = User::where('email', $email)->first();
        if (!$user) return ['error' => 'User not found'];

        $this->setSession('_authenticated', true);
        $this->setSession('user', ['id' => $user->id, 'email' => $user->email]);

        $this->send([
            'type' => 'user_login',
            'message' => 'Login success',
            'user' => $user
        ]);

        return ['message' => 'Login success', 'user' => $user];
    }

    public function logout() {
        $this->setSession('_authenticated', false);
        $this->setSession('user', null);
        return ['message' => 'Logged out'];
    }
}
```

---

## 🔐 Authentication and Public Methods

### 🔒 Security Flow:

* If `_authenticated` is not `true`, commands are **blocked**
* Unless they’re whitelisted in `$public` array

### ✅ Example:

```php
public static array $public = ['login', 'register'];
```

All other methods require authentication.

---

## 📡 Message Routing and Dispatch

The framework supports:

✅ Dynamic route like `user.getAll` → `UserHandler::getAll()`
✅ Automatic param injection
✅ Reflection-based required param validation

### ✅ Example handler:

```php
public function update(int $id, string $name = null)
```

Client must send:

```json
{
  "cmd": "user.update",
  "data": {
    "id": 1,
    "name": "New Name"
  }
}
```

If a required param (e.g., `id`) is missing → ❌ automatic error response.

---

## 🧠 Handler Session Access

```php
$this->setSession('user', ['id' => 1]);
$user = $this->getSession('user');
$role = $this->getSession('user.role'); // dot notation
```

---

## 📤 Sending Messages

### To current connection:

```php
$this->send(['msg' => 'You are connected']);
```

### To everyone else:

```php
$this->sendOther(['msg' => 'Someone joined']);
```

### To conditionally matched users:

```php
$this->sendByCondition(['msg' => 'Hello'], ['user.role' => 'admin'], 'all'); // OR mode optional
```

---

## 🚀 Start Server

```bash
php server.php
```

Expected output:

```
[WebSocketServer][2025-07-16 10:00:00] WebSocketServer initialized
[WebSocketServer][2025-07-16 10:00:01] New connection: 1
✅ Listening at ws://localhost:8080
```

---

## 🧪 JavaScript Client Example

```js
const ws = new WebSocket("ws://localhost:8080");

ws.onopen = () => {
  ws.send(JSON.stringify({
    cmd: "user.login",
    data: { email: "admin@example.com" }
  }));
};

ws.onmessage = (e) => {
  const res = JSON.parse(e.data);
  console.log("Response:", res);
};
```

---

## 📦 Extra Features You Can Add

| Feature              | Description                                     |
| -------------------- | ----------------------------------------------- |
| ✅ `public` whitelist | Allow unauthenticated commands (like login)     |
| 🔄 Reflection        | Auto-validate and inject method parameters      |
| 🔐 Auth middleware   | Block private commands unless logged in         |
| 🧠 Sessions          | Store user/session data per WebSocket client    |
| 📡 Send / Broadcast  | Built-in `send`, `sendOther`, `sendByCondition` |
| 🧰 Extensible        | Easily add rooms, events, rate-limiters, etc.   |

---

Let me know if you’d like:

* 💾 DB persistence for sessions
* 📡 Broadcast rooms
* 🧩 Dynamic handler registration
* 🧪 WebSocket test client (UI)

---
