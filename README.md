# 📡 PHP WebSocket Server Framework Documentation

## ✅ Overview

This lightweight PHP WebSocket server allows class-based handler registration, dynamic message routing, and session-based messaging. It is structured similarly to Laravel and supports:

* Handler-based commands (like `user.login`)
* Per-connection session variables
* Broadcast, send, and conditional messaging
* JSON-based message protocol

---

## 📁 Project Structure

```
/                     → Root folder
├── server.php        → Entry point
├── autoload.php      → Custom autoloader
├── vendor/           → Composer dependencies
├── core/
│   ├── WebSocketServer.php → Main server logic
│   └── Handler.php         → Base handler class
├── Handlers/
│   └── UserHandler.php     → Example handler (user.login)
```

---

## 💬 Message Format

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
    "user": "admin@example.com"
  }
}
```

### 🔹 Server → Client (error)

```json
{
  "success": false,
  "error": "Handler class 'Handlers\\UserHandler' not found"
}
```

---

## 📚 Handler Guide

### 🔸 Create a Handler

Create a file like `Handlers/ChatHandler.php`

```php
<?php
namespace Handlers;

use core\Handler;

class ChatHandler extends Handler {
    public function send($data) {
        return [
            'message' => $data['message'] ?? 'Empty'
        ];
    }
}
```

### 🔸 Trigger From Client

```json
{
  "cmd": "chat.send",
  "data": { "message": "Hello everyone" }
}
```

---

## 🔐 Session Storage (Per-Connection)

```php
// Set structured session
$this->server->set($this->conn, 'user', [
  'id' => 1,
  'name' => 'Tuhin',
  'role' => 'admin',
  'dept' => 'HR'
]);

// Get session value
$user = $this->server->get($this->conn, 'user');

// Get nested value (e.g., user.role)
$role = $this->server->get($this->conn, 'user.role');
```

---

## 📡 Sending Messages

### 🔹 To current connection

```php
$this->server->send($this->conn, ['msg' => 'Hello']);
```

### 🔹 To all others

```php
$this->server->sendOther($this->conn, ['msg' => 'Someone joined']);
```

### 🔹 To those who match all conditions (AND)

```php
$this->server->sendByCondition(
  ['msg' => 'Admins from HR'],
  ['user.role' => 'admin', 'user.dept' => 'HR'],
  'all' // Optional (default)
);
```

### 🔹 To those who match any condition (OR)

```php
$this->server->sendByCondition(
  ['msg' => 'Match any'],
  ['user.role' => 'admin', 'user.dept' => 'Sales'],
  'any'
);
```

---

## 🚀 Starting the Server

Run using PHP CLI:

```bash
php server.php
```

Expected Output:

```
WebSocketServer initialized
✅ WebSocket running at ws://localhost:8080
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

ws.onmessage = (e) => console.log("Response:", JSON.parse(e.data));
```

---

## ✅ Ready for Extension

This setup is flexible. You can add:

* Room/group support
* Auth middleware
* Redis or DB session sync
* Dynamic handler loading

Let me know if you want these features added!
