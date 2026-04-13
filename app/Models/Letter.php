<?php

namespace App\Models;

use App\Models\Letters\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

   class Letter extends Model
{
    
    use HasFactory;
    protected $fillable = ['category_id', 'order', 'title', 'write', 'prononce', 'description', 'example', 'mark', 'slug', 'sound', 'exsound', 'chb_sound', "chb_exsound"];

    public function category() : BelongsTo{
       return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName()
    {
      return 'slug';
    }
}
