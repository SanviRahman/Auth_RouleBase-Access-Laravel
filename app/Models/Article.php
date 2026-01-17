<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'author'
    ];

    //যদি Spatie Permission ব্যবহার করেন
    // public function permissions()
    // {
    //     return $this->belongsToMany(Permission::class);
    // }
}