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
        'quantity',
        'transaction_date',
        'notes'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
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
