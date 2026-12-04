<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageRecord extends Model
{
    protected $table = 'usage_records';

    protected $fillable = [
        'respondent_id',
        'product_id',
        'usage_frequency',
        'monthly_expense',
        'usage_date',
    ];

    public function respondent()
    {
        return $this->belongsTo(Respondent::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}