<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class BlogCategory extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'title',
        'slug',
        'status',
        'shortdescription',
        'description',
        'categoryimage',
        'banner',
        'categoryimagealttext',
        'banneralttext',
        'metatitle',
        'metakeywords',
        'metadescription',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function news()
    {
        return $this->hasMany(News::class, 'category_id', 'id');
    }
}
