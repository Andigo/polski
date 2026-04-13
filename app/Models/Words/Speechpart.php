<?php

namespace App\Models\Words;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speechpart extends Model
{
    use HasFactory;

    protected $fillable = [
      'rus', 
      'pol', 
      'rus_question', 
      'pol_question',
      'slug',
      "note",
      'color'];

     public function polWords() {
        return $this->hasMany(PolWord::class);
    }

     public function rusWords() {
        return $this->hasMany(RusWord::class);
    }
}
