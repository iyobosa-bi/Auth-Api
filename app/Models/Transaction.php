<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    
    public function user()
    {
        return $this->belongsTo(User::class,'trans_user_id');    
        
    }

    public function account()
    {
        return $this->belongsTo(Account::class,'trans_account_id');
    }

    public function transfer()
    {
        return $this->belongsTo(Transfer::class,'transfer_id');   
    }


}
