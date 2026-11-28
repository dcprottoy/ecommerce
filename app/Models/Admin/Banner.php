<?php

namespace App\Models\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Banner extends Model
{
    use HasFactory;

    protected $table = 'banners';

    protected $fillable = [
        'title',
        'title_highlight',
        'subtitle',
        'badge',
        'offer_price',
        'regular_price',
        'discount_tag',
        'btn_text',
        'btn_url',
        'image',
        'bg_color',
        'status',
        'sort_order',
        'date',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
        'date' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($banner) {
            if (Auth::check() && empty($banner->created_by)) {
                $banner->created_by = Auth::id();
            }
            if (empty($banner->date)) {
                $banner->date = now();
            }
        });

        static::updating(function ($banner) {
            if (Auth::check()) {
                $banner->updated_by = Auth::id();
            }
            $banner->date = now();
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the full URL for the banner image.
     */
    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('images/banner-placeholder.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('uploads/banners/' . $this->image);
    }
}
