// db.js
class LocalDB {
  constructor(serverUrl) {
    this.serverUrl = serverUrl;
    this.db = {}; // cache in memory
    this.loadFromStorage();
  }

  loadFromStorage() {
    const data = localStorage.getItem("localdb");
    if (data) {
      this.db = JSON.parse(data);
    }
  }

  saveToStorage() {
    localStorage.setItem("localdb", JSON.stringify(this.db));
  }

  table(tableName) {
    if (!this.db[tableName]) this.db[tableName] = [];
    return new Table(this, tableName);
  }

  async sendRequest(cmd, parameters) {
    try {
      const res = await fetch(this.serverUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ cmd, parameters }),
      });
      const data = await res.json();
      if (!res.ok || data.error) throw new Error(data.error || "Server error");
      return data;
    } catch (err) {
      console.error("Server request failed:", err);
      throw err;
    }
  }
}

class Table {
  constructor(db, tableName) {
    this.db = db;
    this.tableName = tableName;
  }

  getAll() {
    return this.db.db[this.tableName] || [];
  }

  find(query = {}) {
    let rows = this.getAll();
    return rows.filter(row =>
      Object.entries(query).every(([key, value]) => row[key] === value)
    );
  }

  async get(query = {}) {
    let result = this.find(query);
    if (result.length > 0) return result;

    // Not found locally → ask server
    const response = await this.db.sendRequest(`${this.tableName}.find`, {
      query,
      options: {},
    });

    if (response && response.data) {
      // cache in local
      this.db.db[this.tableName].push(...response.data);
      this.db.saveToStorage();
      return response.data;
    }
    return [];
  }

  async insert(doc) {
    const response = await this.db.sendRequest(`${this.tableName}.create`, {
      document: doc,
    });

    if (response && response.success) {
      this.db.db[this.tableName].push(response.data);
      this.db.saveToStorage();
      return response.data;
    }
    throw new Error(response.error || "Insert failed");
  }

  async update(query, updateData) {
    const response = await this.db.sendRequest(`${this.tableName}.update`, {
      query,
      update: updateData,
    });

    if (response && response.success) {
      // Update local
      this.db.db[this.tableName] = this.db.db[this.tableName].map(row =>
        Object.entries(query).every(([k, v]) => row[k] === v)
          ? { ...row, ...updateData }
          : row
      );
      this.db.saveToStorage();
      return response.data;
    }
    throw new Error(response.error || "Update failed");
  }

  async delete(query) {
    const response = await this.db.sendRequest(`${this.tableName}.delete`, {
      query,
    });

    if (response && response.success) {
      // remove from local
      this.db.db[this.tableName] = this.db.db[this.tableName].filter(
        row => !Object.entries(query).every(([k, v]) => row[k] === v)
      );
      this.db.saveToStorage();
      return response.data;
    }
    throw new Error(response.error || "Delete failed");
  }
}

export default LocalDB;
