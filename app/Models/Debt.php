<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = ['user_id', 'person_id', 'type', 'amount', 'note', 'date', 'is_settled', 'settled_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function person()
    {
        return $this->belongsTo(People::class, 'person_id');
    }
}