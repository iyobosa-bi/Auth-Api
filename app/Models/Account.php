<?php


namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Account extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];

    //an account belongs to a user
    public function user() {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function transactions(){
        return $this->hasMany(Transaction::class,'trans_account_id');
    }

}
