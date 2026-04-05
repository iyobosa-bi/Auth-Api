<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use HasFactory;

    public function sender(){
        return $this->belongsTo(User::class,'sender_id');
    }

    public function recipient(){
        return $this->belongsTo(User::class,'receipient_id');
    }

    public function senderAccount(){
        return $this->belongsTo(Account::class,'sender_account_id');       
    }

    public function recipientAccount(){
        return $this->belongsTo(Account::class,'receipient_account_id');       
    }

    public function transactions(){
        return $this->hasMany(Transaction::class,'transfer_id')
        ;
    }

}
