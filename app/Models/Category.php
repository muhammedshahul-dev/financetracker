<?php

namespace App\Models;

use App\Models\EventExpense;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'color'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function eventExpenses()
    {
        return $this->hasMany(EventExpense::class);
    }
}