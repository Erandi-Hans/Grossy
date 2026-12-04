<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    //fillable property
    protected $fillable = [
        'code',
        'name',
        'quantity',
        'unit_price',
        'reorder_level',
        'image',
        'description',
        'created_by'];

    //eloquent relationships
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
}
