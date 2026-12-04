<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //fillable property
    protected $fillable = [
        "name","phone","email","address","created_by"];
    //eloquent relationships
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
}
