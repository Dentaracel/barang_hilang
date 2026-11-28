<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    protected $fillable = ['user_id', 'viewed_user_id'];

    public function viewed()
    {
        return $this->belongsTo(User::class, 'viewed_user_id');
    }
}