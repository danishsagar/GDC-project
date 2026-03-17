<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Article extends Model
{
protected $fillable = [
    'title',
    'content',
    'description',
    'user_id', // add this
];

  use App\Models\User;

public function author()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
