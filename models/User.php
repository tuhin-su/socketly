<?php
namespace models;

use Illuminate\Database\Eloquent\Model;

class User extends Model {
    protected $connection = 'sqlite';
    protected $table = 'users';
    protected $fillable = ['name', 'email'];
}
