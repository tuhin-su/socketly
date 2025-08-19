# Local DB
* **CRUD** (Create, Read, Update, Delete)
* **Querying** (`find`, `where`, `filter`)
* **Pagination**
* **Sorting**
* **Joins** (inner, left, right, cross)
* **Fallback server requests** (if data not found locally)

I’ll prepare a **developer-style documentation** explaining how to use your service step by step with examples.

---

# 📘 LocalDB Documentation

A **MongoDB-like wrapper for browser storage** that:

* Stores collections locally (`localStorage` / `IndexedDB`)
* Syncs with a server when needed (`insert`, `update`, `delete`, or `not found`)
* Provides **MongoDB-like query syntax** for frontend apps

---

## 🚀 Setup

```javascript
import { LocalDB } from "./LocalDB";

// Initialize LocalDB
const db = new LocalDB("myAppDB", {
  serverUrl: "https://api.example.com/db", 
  fallback: async (cmd, parameters) => {
    // default fallback request if data not found
    const res = await fetch("https://api.example.com/db", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ cmd, parameters }),
    });
    return res.json();
  }
});
```

---

## 📂 Collections

```javascript
const users = db.collection("users");
const orders = db.collection("orders");
```

Each collection works like a **MongoDB collection**.

---

## 🟢 Insert

```javascript
await users.insert({ id: 1, name: "Alice", age: 25 });
await users.insertMany([
  { id: 2, name: "Bob", age: 30 },
  { id: 3, name: "Charlie", age: 28 }
]);
```

👉 Sends request:

```json
{
  "cmd": "users.insert",
  "parameters": { "document": { "id": 1, "name": "Alice", "age": 25 } }
}
```

---

## 🔵 Find

### Find All

```javascript
const allUsers = await users.find();
```

### Find with Query

```javascript
const result = await users.find({ age: { $gt: 20 } });
```

👉 Uses Mongo-style operators:

* `$eq`, `$ne`
* `$gt`, `$gte`, `$lt`, `$lte`
* `$in`, `$nin`

---

## 🟡 Where / Filtering

```javascript
const result = await users
  .where({ age: { $gte: 25 } })
  .where({ name: { $ne: "Charlie" } })
  .find();
```

---

## 🔄 Update

```javascript
await users.update({ id: 1 }, { $set: { age: 26 } });
```

👉 Sends request:

```json
{
  "cmd": "users.update",
  "parameters": {
    "query": { "id": 1 },
    "update": { "$set": { "age": 26 } }
  }
}
```

---

## ❌ Delete

```javascript
await users.delete({ id: 2 });
```

👉 Sends request:

```json
{
  "cmd": "users.delete",
  "parameters": { "query": { "id": 2 } }
}
```

---

## 📑 Pagination

```javascript
const page1 = await users.find({}, { limit: 10, skip: 0 });
const page2 = await users.find({}, { limit: 10, skip: 10 });
```

---

## 📌 Sorting

```javascript
const sorted = await users.find({}, { sort: { age: -1 } }); // descending
```

---

## 🔗 Joins

LocalDB supports **join-like operations** (mimicking SQL/MongoDB `$lookup`).

### Inner Join

```javascript
const result = await users.join(orders, {
  localField: "id",
  foreignField: "userId",
  as: "userOrders"
});
```

Returns:

```json
[
  { "id": 1, "name": "Alice", "userOrders": [ { "orderId": 101, "userId": 1 } ] }
]
```

---

### Left Join

```javascript
await users.leftJoin(orders, {
  localField: "id",
  foreignField: "userId",
  as: "orders"
});
```

---

### Right Join

```javascript
await orders.rightJoin(users, {
  localField: "userId",
  foreignField: "id",
  as: "userDetails"
});
```

---

### Cross Join

```javascript
await users.crossJoin(orders, { as: "userOrderPairs" });
```

---

## 🔄 Fallback Requests

If a query result is **not found locally**, `fallback()` runs automatically.

Example:

```javascript
const result = await users.find({ id: 99 }); // not in local DB
// Fallback sends request:
{
  "cmd": "users.find",
  "parameters": {
    "query": { "id": 99 },
    "options": {}
  }
}
```

The response is **cached locally** for future queries.

---

## ✅ Supported Operations

✔ Insert / InsertMany
✔ Find / FindOne
✔ Update
✔ Delete
✔ Filtering (`where`, `$eq`, `$gt`, `$in`, etc.)
✔ Sorting
✔ Pagination (`limit`, `skip`)
✔ Joins (`inner`, `left`, `right`, `cross`)
✔ Fallback server requests

---

## 📌 Example Full Flow

```javascript
// Insert user
await users.insert({ id: 1, name: "Alice" });

// Insert order
await orders.insert({ orderId: 101, userId: 1, amount: 500 });

// Query with join
const result = await users.join(orders, {
  localField: "id",
  foreignField: "userId",
  as: "orders"
});

console.log(result);
/*
[
  {
    "id": 1,
    "name": "Alice",
    "orders": [ { "orderId": 101, "userId": 1, "amount": 500 } ]
  }
]
*/
```

---

⚡ With this, your **LocalDB acts like MongoDB** but runs in the **browser** with **server sync**.

---

Do you want me to also **generate the full implementation code** (with `LocalDB`, `Collection`, join logic, operators) along with this documentation?
