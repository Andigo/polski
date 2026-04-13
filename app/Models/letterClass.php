<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterClass extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'order', 'boot_class'];
    
    public function letters(){
        return $this->hasMany(Letter::class);
    }
}
