import { Button, Typography, Card, Row, Col } from "antd";
import { motion } from "framer-motion";
import { Link } from "react-router-dom";

const { Title, Paragraph } = Typography;

export default function Welcome() {
  return (
    <div className="w-full">
      {/* Hero Section */}
      <motion.section
        className="flex flex-col items-center justify-center h-screen bg-gradient-to-r from-blue-100 to-blue-300 text-center px-6"
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
      >
        <motion.div
          initial={{ y: -50 }}
          animate={{ y: 0 }}
          transition={{ duration: 0.8 }}
        >
          <Title level={1} className="!text-5xl font-bold">
            Welcome to MyApp 🚀
          </Title>
          <Paragraph className="mt-4 text-lg text-gray-700">
            Experience a modern login & registration flow with animations
          </Paragraph>
        </motion.div>

        <div className="flex gap-4 mt-8">
          <Link to="/login">
            <Button type="primary" size="large">
              Login
            </Button>
          </Link>
          <Link to="/register">
            <Button size="large">Register</Button>
          </Link>
        </div>
      </motion.section>

      {/* Features Section */}
      <motion.section
        className="py-20 bg-white px-8"
        initial={{ opacity: 0, y: 50 }}
        whileInView={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.8 }}
        viewport={{ once: true }}
      >
        <Title level={2} className="text-center mb-12">
          Features ✨
        </Title>
        <Row gutter={[24, 24]} justify="center">
          {[
            {
              title: "Fast Authentication",
              desc: "Secure and blazing fast login with JWT & OAuth2.",
            },
            {
              title: "Modern UI",
              desc: "Ant Design + Framer Motion + Tailwind = ❤️",
            },
            {
              title: "Responsive",
              desc: "Works on all devices: desktop, tablet, and mobile.",
            },
          ].map((feature, i) => (
            <Col xs={24} md={8} key={i}>
              <motion.div
                whileHover={{ scale: 1.05 }}
                transition={{ type: "spring", stiffness: 200 }}
              >
                <Card
                  title={feature.title}
                  bordered={false}
                  className="shadow-lg rounded-2xl"
                >
                  <Paragraph>{feature.desc}</Paragraph>
                </Card>
              </motion.div>
            </Col>
          ))}
        </Row>
      </motion.section>

      {/* About Section */}
      <motion.section
        className="py-20 bg-gray-50 px-8 text-center"
        initial={{ opacity: 0, y: 50 }}
        whileInView={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.8 }}
        viewport={{ once: true }}
      >
        <Title level={2}>About MyApp</Title>
        <Paragraph className="max-w-2xl mx-auto mt-4 text-gray-600">
          MyApp is designed to simplify your workflow. With a modern interface,
          intuitive navigation, and powerful features, it helps you focus on
          what truly matters.
        </Paragraph>
      </motion.section>

      {/* Call to Action */}
      <motion.section
        className="py-20 bg-gradient-to-r from-blue-500 to-indigo-600 text-center text-white"
        initial={{ opacity: 0, y: 50 }}
        whileInView={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.8 }}
        viewport={{ once: true }}
      >
        <Title level={2} className="!text-white">
          Ready to get started?
        </Title>
        <Paragraph className="max-w-xl mx-auto mt-2 text-blue-100">
          Join thousands of users who already love MyApp.
        </Paragraph>
        <div className="mt-6">
          <Link to="/register">
            <Button type="primary" size="large" className="!bg-white !text-blue-600">
              Create an Account
            </Button>
          </Link>
        </div>
      </motion.section>

      {/* Footer */}
      <footer className="py-6 bg-gray-900 text-center text-gray-400">
        © {new Date().getFullYear()} MyApp. All rights reserved.
      </footer>
    </div>
  );
}
