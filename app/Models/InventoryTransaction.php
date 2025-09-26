<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class InventoryTransaction extends Model
{
    //
    use LogsActivity;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'stock_quantity',
        'transaction_date',
        'direction',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        // When created, apply stock change
        static::created(function ($transaction) {
            $transaction->applyStockChange();
        });
    }

    /**
     * Apply stock change to the product
     */
    protected function applyStockChange()
    {
        if ($this->direction === 'IN') {
            $this->product->increment('stock_quantity', $this->stock_quantity);
        } elseif ($this->direction === 'OUT') {
            $this->product->decrement('stock_quantity', $this->stock_quantity);
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('invetoryTransaction')
            ->logFillable()        // log all fillable fields
            ->logOnlyDirty()       // only log changed attributes
            ->dontSubmitEmptyLogs();
    }

    // ✅ Relationship to staff (user)
    public function staff()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
