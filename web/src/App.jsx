import React from 'react';
import { ConfigProvider } from 'antd';
import { motion } from 'framer-motion';
import { Button, Card, Space } from 'antd';
import { HeartFilled } from '@ant-design/icons';
import './App.css';

const App = () => {
  return (
    <ConfigProvider
      theme={{
        token: {
          colorPrimary: '#1677ff',
        },
      }}
    >
      <div className="w-full h-full bg-red-400">
        dsds
      </div>
    </ConfigProvider>
  );
};

export default App;
