<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin';

    protected $fillable = [
        'name', 'username', 'email', 'password',
    ];

    // ✅ This tells Laravel to use `username` instead of `email`
  public function getAuthIdentifier()
    {
        return $this->id;
    }
}
