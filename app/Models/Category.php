<?php

namespace App\Models;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    use Sluggable;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'shortdescription',
        'categoryimage',
        'banner',
        'categoryimagealttext',
        'banneralttext',
        'parentid',
        'applications',
        'sortorder',
        'metatitle',
        'metakeywords',
        'metadescription',
        'manual_json_ld',
        'status',
    ];

    protected $casts = [
        'manual_json_ld' => 'array',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parentid');
    }

    public function parentcategory()
    {
        return $this->belongsTo(Category::class, 'parentid');
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'catids');
    }
}
