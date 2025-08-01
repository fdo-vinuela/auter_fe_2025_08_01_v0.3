<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ot extends Model
{
    //
    protected $fillable = ['ot_number','contract_id', 'user_id_contract_manager', 'user_id_project_manager', 'user_id_created_by', 'type', 'description', 'status', 'date', 'start_date', 'end_date', 'internal_date', 'task'];
    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
    public function userContractManager()
    {
        return $this->belongsTo(User::class, 'user_id_contract_manager');
    }
    public function userProjectManager()
    {
        return $this->belongsTo(User::class, 'user_id_project_manager');
    
    }
    public function userCreatedBy()
    {
        return $this->belongsTo(User::class, 'user_id_created_by');
    }
    public function requests()
    {
        return $this->hasMany(Request::class);
    }
    public function scopeFilterByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }
}