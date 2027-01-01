<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable =
        [
            'name',
            'slug',
            'image',
            'status',
            'parent_id'
        ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->withDefault(['name' => 'دسته بندی اصلی']);
    }

    public function childCategory(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function categoryAttributes(): HasMany
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    public static function getCategories(): array
    {
        $array = [];
        $categories = self::query()->with('childCategory')
            ->whereNull('parent_id')->get();
        foreach ($categories as $category1) {
            $array[$category1->id] = $category1->name;
            foreach ($category1->childCategory as $category2) {
                $array[$category2->id] = ' -- ' . $category2->name;
            }
        }
        return $array;
    }

    protected static function boot(): void
    {
        parent::boot();
        static::deleting(function ($category) {
            foreach ($category->childCategory()->withTrashed()->get() as $child) {
                if ($category->isForceDeleting()) {
                    $child->forceDelete();
                } else {
                    $child->delete();
                }
            }
        });
        static::restoring(function ($category) {
            foreach ($category->childCategory()->onlyTrashed()->get() as $child) {
                $child->restore();
            }
        });
        static::forceDeleted(function ($category) {
            if ($category->image) {
                $imagePath = 'images/categories/' . $category->image;

                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
        });
    }
}
