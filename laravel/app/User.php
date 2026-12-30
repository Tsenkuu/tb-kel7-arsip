<?php
namespace App;
class User extends \Illuminate\Foundation\Auth\User
{
    protected $table = 'arsiva_users';
    protected $hidden = ['password'];
    protected $fillable = ['name','email','password'];
}
