<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'name', 'order', 'data'];

    public function koniugacjas(){
        return $this->hasMany(Koniugacja::class);
    }

    public function koniugInfs() {
        return $this->hasMany(KoniugInf::class);
    }
    protected $table = 'czas';
}
