<?php

namespace App\Models\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProductCategory extends Model
{
    use HasFactory;

    protected $table = 'product_categories';

    protected $fillable = [
        'product_type_id',
        'name_eng',
        'name_bang',
        'created_by',
        'updated_by',
        'date',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    /**
     * The "booted" method of the model.
     * Automatically handles created_by, updated_by and date with timestamp.
     */
    protected static function booted(): void
    {
        static::creating(function (ProductCategory $model) {
            if (Auth::check()) {
                $model->created_by = $model->created_by ?? Auth::id();
                $model->updated_by = Auth::id();
            }
            $model->date = now();
        });

        static::updating(function (ProductCategory $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
            $model->date = now();
        });
    }

    /**
     * Get the parent Product Type.
     */
    public function productType()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    /**
     * Get the user who created this category.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this category.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function subCategories()
    {
        return $this->hasMany(ProductSubCategory::class, 'product_category_id');
    }
}
