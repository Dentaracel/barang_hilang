<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    protected $fillable = ['user_id', 'email', 'method', 'success', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return ['success' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}