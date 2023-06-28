<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class pos_model extends Model implements Authenticatable
{
    use HasFactory;
    protected $table = 'staff';
    protected $primaryKey = 'user_id';

    function getAuthIdentifierName() {
        return 'user_id';
    }
    public function getAuthIdentifier() {
        return $this->user_id;
    }

    public function getAuthPassword()
    {
        return $this->password;
    }
    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}
