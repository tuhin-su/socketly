import React from 'react';
import { ConfigProvider } from 'antd';
import './App.css';
import { Routes, Route } from "react-router-dom";

// Importing pages
import Welcome from './pages/Welcome';
import Login from './pages/Login';
import Register from './pages/Register';

const App = () => {
  return (
    <ConfigProvider
      theme={{
        token: {
          colorPrimary: "#1677ff",
          borderRadius: 12,
          fontFamily: "'Inter', sans-serif",
          colorBgContainer: "#f9f9f9",
        },
      }}
    >
      <div className="w-full h-screen flex items-center justify-center">
        <Routes>
          <Route path="/" element={<Welcome />} />
          <Route path="/login" element={<Login />} />
          <Route path="/register" element={<Register />} />
        </Routes>
      </div>
    </ConfigProvider>
  );
};

export default App;
