<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Product extends Model
{
    //
    use LogsActivity;

    protected $fillable = [

        'category_id',
        'supplier_id',
        'sku',
        'image',
        'brand',
        'description',
        'price',
        'stock_quantity',
        'expiration_date',

    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product')
            ->logFillable()        // log all fillable fields
            ->logOnlyDirty()       // only log changed attributes
            ->dontSubmitEmptyLogs();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
