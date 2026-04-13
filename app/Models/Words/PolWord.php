<?php

namespace App\Models\Words;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolWord extends Model
{
    use HasFactory;

    protected $fillable = [
      'name', 
      'speechpart_id', 
      'sound', 
      'note', 
      'transscript', 
      'translate'];

    public function speechpart(){
       return $this->belongsTo(Speechpart::class);
    }

    public function translates(){
        return $this->belongsToMany(RusWord::class, 'rus_pol');
    }
}
