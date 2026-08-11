<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Asset;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'categories_id';

    protected $fillable = [
        'name',
        'description',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id', 'categories_id');
    }
}