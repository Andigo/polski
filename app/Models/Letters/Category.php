<?php

namespace App\Models\Letters;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Letter;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'order', 'boot_class', 'color'];
    
    public function letters() {
       return $this->hasMany(Letter::class);
    }
}
