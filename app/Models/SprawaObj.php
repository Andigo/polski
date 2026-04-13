<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SprawaObj extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'name', 'order', 'data'];

    public function sprawas(){
        return $this->hasMany(Sprawa::class);
    }

    public function sprawaInfs() {
        return $this->hasMany(SprawaInf::class);
    }
 
}
