<?php
namespace core;

use Illuminate\Database\Capsule\Manager as Capsule;

class DB {
    protected static $capsule;

    public static function init() {
        if (!self::$capsule) {
            $config = include(__DIR__ . '/../config/database.php');
            $capsule = new Capsule;
            foreach ($config as $name => $db) {
                $capsule->addConnection($db, $name);
            }
            $capsule->setAsGlobal();
            $capsule->bootEloquent();
            self::$capsule = $capsule;
        }
    }

    public static function connection($name = null) {
        self::init();
        return self::$capsule->getConnection($name);
    }
}
