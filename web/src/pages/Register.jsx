import { Card, Form, Input, Button, Typography } from "antd";
import { motion } from "framer-motion";
import { Link } from "react-router-dom";

const { Title, Text } = Typography;

export default function Register() {
  const onFinish = (values) => {
    console.log("Registration Success:", values);
  };

  return (
    <motion.div
      className="flex h-screen"
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
    >
      {/* Left Side - Branding / Welcome */}
      <motion.div
        className="hidden md:flex flex-1 bg-primary flex-col justify-center items-center text-white p-10"
        initial={{ x: -100 }}
        animate={{ x: 0 }}
      >
        <Title level={2} className="!text-white">
          Welcome to Devion 🚀
        </Title>
        <Text className="!text-gray-200 text-lg text-center mt-4 max-w-md">
          Create your account and explore modern UI with Ant Design + Tailwind + Framer Motion.
        </Text>
      </motion.div>

      {/* Right Side - Register Form */}
      <motion.div
        className="flex flex-1 justify-center items-center bg-gray-50 dark:bg-neutral-900"
        initial={{ x: 100 }}
        animate={{ x: 0 }}
      >
        <Card
          title={<Title level={3}>Create Account</Title>}
          className="w-full max-w-md shadow-xl rounded-2xl"
        >
          <Form layout="vertical" onFinish={onFinish}>
            <Form.Item label="Full Name" name="name" rules={[{ required: true }]}>
              <Input placeholder="Enter your name" />
            </Form.Item>
            <Form.Item label="Email" name="email" rules={[{ required: true, type: "email" }]}>
              <Input placeholder="Enter your email" />
            </Form.Item>
            <Form.Item
              label="Password"
              name="password"
              rules={[{ required: true, min: 6 }]}
            >
              <Input.Password placeholder="Enter your password" />
            </Form.Item>
            <Form.Item>
              <Button type="primary" htmlType="submit" block size="large">
                Register
              </Button>
            </Form.Item>
          </Form>
          <p className="text-center mt-2 text-sm">
            Already have an account?{" "}
            <Link to="/login" className="text-primary hover:underline">
              Login
            </Link>
          </p>
        </Card>
      </motion.div>
    </motion.div>
  );
}
