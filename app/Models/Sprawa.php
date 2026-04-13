<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sprawa extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'name', 'slug', 'question'];

    public function getRouteKeyName()
    {
      return 'slug';
    }

    public function sprawaInfs() {
        return $this->hasMany(SprawaInf::class);
    }
}
