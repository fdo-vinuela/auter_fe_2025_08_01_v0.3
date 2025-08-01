<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    //
    protected $fillable = ['ot_id','priority','equipment','comment','controller','license','otu','ups','daps','cctv','date_contract_manager','date_planned_delivery','status', 'type_controller','user_id_created_by'];

    public function ot()
    {
        return $this->belongsTo(Ot::class);
    }
    public function userCreatedBy()
    {
        return $this->belongsTo(User::class, 'user_id_created_by');
    }
}
