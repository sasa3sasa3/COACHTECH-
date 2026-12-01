<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];

    // リレーション
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // 検索機能
    public function scopeKeywordSearch($query, $keyword)
    {
        if (! empty($keyword)) {
            $query->where(function ($query) use ($keyword) {
                $query->where('first_name', 'like', '%'.$keyword.'%')
                    ->orWhere('last_name', 'like', '%'.$keyword.'%')
                    ->orWhere('email', 'like', '%'.$keyword.'%');
            });
        }

        return $query;
    }

    public function scopeGenderSearch($query, $gender)
    {
        if (! empty($gender)) {
            $query->where('gender', $gender);
        }

        return $query;
    }

    public function scopeCategorySearch($query, $category_id)
    {
        if (! empty($category_id)) {
            $query->where('category_id', $category_id);
        }

        return $query;
    }

    public function scopeDateSearch($query, $date)
    {
        if (! empty($date)) {
            $query->whereDate('created_at', $date);
        }

        return $query;
    }
}
