<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //fillable property
    protected $fillable = [
        "name","phone","email","address","created_by",'loyalty_points',
        'is_active'];

        /**
     * Define attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'loyalty_points' => 'integer',
            'is_active'      => 'boolean',
        ];
    }
    //eloquent relationships
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
}
