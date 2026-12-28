<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    /**
     * Allowed product categories shared across validation, filters, and forms (DRY).
     *
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'Groceries',
        'Beverages',
        'Dairy',
        'Bakery',
        'Fresh Produce',
        'Snacks',
        'Household',
        'Personal Care',
    ];

    /**
     * Allowed measurement units for stock items.
     *
     * @var array<int, string>
     */
    public const UNITS = [
        'pcs',
        'kg',
        'g',
        'L',
        'ml',
        'pack',
        'bottle',
        'box',
    ];

    /**
     * Attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sku',
        'name',
        'category',
        'unit',
        'cost_price',
        'unit_price',
        'quantity',
        'reorder_level',
        'expiry_date',
        'image',
        'description',
        'created_by',
        'is_active',];

        /**
     * Define attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cost_price'    => 'decimal:2',
            'unit_price'    => 'decimal:2',
            'quantity'      => 'integer',
            'reorder_level' => 'integer',
            'expiry_date'   => 'date',
            'is_active'     => 'boolean',
        ];
    }

    /**
     * Determine the current inventory level status for UI badges and reporting.
     */
    public function stockStatus(): string
    {
        if ($this->quantity <= 0) {
            return 'out_of_stock';
        }

        if ($this->quantity <= $this->reorder_level) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    //eloquent relationships
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(Category::class);
}
    
}
