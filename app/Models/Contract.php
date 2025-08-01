<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    //
    protected $fillable = ['customer_id', 'contract_number', 'start_date', 'end_date', 'status'];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function ots()
    {
        return $this->hasMany(Ot::class);
    }
    
}
