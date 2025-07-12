<?php
namespace App;

class App {
    protected array $controllers = [];

    public function __construct() {
        $this->registerAllControllers();
    }

    protected function registerAllControllers(): void {
        foreach (glob(__DIR__ . '/Controller/*Controller.php') as $file) {
            require_once $file;

            $className = 'App\\Controller\\' . basename($file, '.php');
            $prefix = strtolower(str_replace('Controller', '', basename($file, '.php'))); // e.g., "auth"

            if (class_exists($className)) {
                $this->controllers[$prefix] = new $className();
            }
        }
    }

    public function handle(string $json): string {
        $request = json_decode($json, true);

        if (!isset($request['command'], $request['data'])) {
            return json_encode(['status' => 'error', 'message' => 'Missing command or data']);
        }

        [$group, $method] = explode('.', $request['command']);

        if (!isset($this->controllers[$group])) {
            return json_encode(['status' => 'error', 'message' => "Controller for '$group' not found"]);
        }

        $controller = $this->controllers[$group];

        if (!method_exists($controller, $method)) {
            return json_encode(['status' => 'error', 'message' => "Method '$method' not found in '$group' controller"]);
        }

        try {
            $result = $controller->$method($request['data']);
            return json_encode($result);
        } catch (\Throwable $e) {
            return json_encode(['status' => 'error', 'message' => 'Exception: ' . $e->getMessage()]);
        }
    }
}
