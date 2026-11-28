<?php

namespace App\Models\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProductSubCategory extends Model
{
    use HasFactory;

    protected $table = 'product_sub_categories';

    protected $fillable = [
        'product_type_id',
        'product_category_id',
        'name_eng',
        'name_bang',
        'created_by',
        'updated_by',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ProductSubCategory $model) {
            if (Auth::check()) {
                $model->created_by = $model->created_by ?? Auth::id();
                $model->updated_by = Auth::id();
            }
            $model->date = now();
        });

        static::updating(function (ProductSubCategory $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
            $model->date = now();
        });
    }

    public function productType()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
