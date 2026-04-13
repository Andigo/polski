<?php

namespace App\Models\Words;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RusWord extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'speechpart_id', 'sound', 'note', 'translate'];

    public function speechpart(){
       return $this->hasOne(Speechpart::class);
    }

    public function translates(){
        return $this->belongsToMany(PolWord::class, 'rus_pol');
    }
}
