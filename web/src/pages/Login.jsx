import { motion } from "framer-motion";
import { Card, Form, Input, Button, Divider, theme } from "antd";
import { UserOutlined, LockOutlined, GoogleOutlined, GithubOutlined } from "@ant-design/icons";
import { useMemo } from "react";

export default function Login() {
  const { token } = theme.useToken();

  const onFinish = (values) => {
    console.log("Login Success:", values);
  };

  // Animated cubes background
  const cubes = useMemo(() => {
    const colors = [
      token.colorPrimary,
      token.colorInfo,
      token.colorSuccess,
      token.colorWarning,
    ];
    return Array.from({ length: 18 }).map((_, i) => ({
      id: i,
      size: 25 + Math.random() * 40,
      top: Math.random() * 100, // %
      left: Math.random() * 100, // %
      color: colors[Math.floor(Math.random() * colors.length)],
      duration: 5 + Math.random() * 4,
      delay: Math.random() * 2,
    }));
  }, [token]);

  return (
    <div
      style={{
        position: "relative",
        width: "100%",
        minHeight: "100vh",
        display: "flex",
        justifyContent: "center",
        alignItems: "center",
        background: `linear-gradient(135deg, ${token.colorBgLayout}, ${token.colorFillSecondary})`,
        overflow: "hidden",
        padding: 16,
      }}
    >
      {/* Animated Background Cubes */}
      {cubes.map((cube) => (
        <motion.div
          key={cube.id}
          style={{
            position: "absolute",
            top: `${cube.top}%`,
            left: `${cube.left}%`,
            width: cube.size,
            height: cube.size,
            backgroundColor: cube.color,
            borderRadius: 8,
            opacity: 0.2,
          }}
          animate={{
            y: [0, -30, 0],
            rotate: [0, 180, 360],
          }}
          transition={{
            duration: cube.duration,
            delay: cube.delay,
            repeat: Infinity,
            ease: "easeInOut",
          }}
        />
      ))}

      {/* Login Card */}
      <Card
        bordered={false}
        style={{
          zIndex: 10,
          width: "100%",
          maxWidth: 420,
          boxShadow: token.boxShadow,
          borderRadius: token.borderRadiusLG,
          background: token.colorBgContainer,
          backdropFilter: "blur(8px)",
        }}
      >
        {/* Header */}
        <div style={{ textAlign: "center", marginBottom: 24 }}>
          <motion.div
            animate={{ rotate: [0, 20, -10, 20, 0] }}
            transition={{ duration: 1.5, repeat: Infinity, repeatDelay: 2 }}
            style={{ fontSize: "2.5rem" }}
          >
            👋
          </motion.div>
          <h1
            style={{
              fontSize: 24,
              fontWeight: 600,
              marginTop: 16,
              color: token.colorText,
            }}
          >
            Welcome Back
          </h1>
          <p style={{ color: token.colorTextSecondary, marginBottom: 0 }}>
            Please login to continue
          </p>
        </div>

        {/* Form */}
        <Form layout="vertical" onFinish={onFinish}>
          <Form.Item
            name="username"
            rules={[{ required: true, message: "Please enter your username!" }]}
          >
            <Input
              prefix={<UserOutlined />}
              placeholder="Username"
              size="large"
            />
          </Form.Item>

          <Form.Item
            name="password"
            rules={[{ required: true, message: "Please enter your password!" }]}
          >
            <Input.Password
              prefix={<LockOutlined />}
              placeholder="Password"
              size="large"
            />
          </Form.Item>

          <Button
            type="primary"
            htmlType="submit"
            size="large"
            block
            style={{ borderRadius: token.borderRadius }}
          >
            Login
          </Button>
        </Form>

        {/* Divider */}
        <Divider plain>or</Divider>

        {/* Social Buttons */}
        <div style={{ display: "flex", gap: 12 }}>
          <Button
            icon={<GoogleOutlined />}
            size="large"
            style={{
              flex: 1,
              backgroundColor: "#DB4437",
              color: "white",
              borderRadius: token.borderRadius,
            }}
          >
            Google
          </Button>
          <Button
            icon={<GithubOutlined />}
            size="large"
            style={{
              flex: 1,
              backgroundColor: "#24292F",
              color: "white",
              borderRadius: token.borderRadius,
            }}
          >
            GitHub
          </Button>
        </div>
      </Card>
    </div>
  );
}
