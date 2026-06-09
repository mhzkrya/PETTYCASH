<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Transaction extends Model
{
    protected $fillable = [
        'company_id',
        'account_id',
        'category_id',
        'user_id',
        'transaction_no',
        'transaction_date',
        'type',
        'amount',
        'description',
        'status',
        'attachment',
        'approved_by',
        'approved_at'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function approver()
{
    return $this->belongsTo(
        \App\Models\User::class,
        'approved_by'
    );
}
protected $casts = [
    'transaction_date' => 'date',
    'approved_at' => 'datetime',
];
}