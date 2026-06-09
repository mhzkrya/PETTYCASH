<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
    'company_id',
    'name',
    'type',
];
public function company()
{
    return $this->belongsTo(Company::class);
}
public function transactions()
{
    return $this->hasMany(Transaction::class);
}
}
