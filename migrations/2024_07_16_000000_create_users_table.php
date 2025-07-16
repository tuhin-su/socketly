<?php
require __DIR__ . '/../vendor/autoload.php';

use core\DB;
use Illuminate\Database\Schema\Blueprint;

// Initialize the DB
DB::connection('sqlite')
  ->getSchemaBuilder()
  ->create('users', function (Blueprint $table) {
    $table->increments('id');
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamps();
});

echo "✅ users table created.\n";
