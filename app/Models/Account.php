<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'opening_balance',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function transactions()
    {
    return $this->hasMany(Transaction::class);
    }

    public function getCurrentBalanceAttribute()
    {
        $income = $this->transactions()
            ->where('status', 'approved')
            ->where('type', 'income')
            ->sum('amount');

        $expense = $this->transactions()
            ->where('status', 'approved')
            ->where('type', 'expense')
            ->sum('amount');

        return $this->opening_balance
            + $income
            - $expense;
    }
}