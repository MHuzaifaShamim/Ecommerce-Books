<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable =[
        'Title',
        'Description',
        'Price',
        'Image',
        'post_id',
    ];
    public function post(){
        return $this->belongsTo(Post::class);
    }
}
