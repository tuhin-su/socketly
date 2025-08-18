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
      <div className="min-h-screen bg-gradient-to-r from-blue-50 to-indigo-100 p-8">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.6 }}
          className="max-w-4xl mx-auto"
        >
          <h1 className="text-4xl font-bold text-center text-gray-800 mb-8">
            React + Ant Design + Tailwind + Framer Motion
          </h1>
          
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <motion.div
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
            >
              <Card title="Ant Design Card" className="shadow-lg">
                <p className="text-gray-600 mb-4">
                  This card uses Ant Design components with Tailwind styling.
                </p>
                <Space>
                  <Button type="primary" icon={<HeartFilled />}>
                    Primary Button
                  </Button>
                  <Button>Default Button</Button>
                </Space>
              </Card>
            </motion.div>

            <motion.div
              initial={{ opacity: 0, x: 50 }}
              animate={{ opacity: 1, x: 0 }}
              transition={{ delay: 0.3, duration: 0.6 }}
              whileHover={{ scale: 1.05 }}
              className="bg-white rounded-lg shadow-lg p-6"
            >
              <h3 className="text-xl font-semibold text-gray-800 mb-4">
                Framer Motion Animation
              </h3>
              <p className="text-gray-600">
                This card demonstrates smooth animations powered by Framer Motion,
                styled with Tailwind CSS utilities.
              </p>
            </motion.div>
          </div>
        </motion.div>
      </div>
    </ConfigProvider>
  );
};

export default App;
