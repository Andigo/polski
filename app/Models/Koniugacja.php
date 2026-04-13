<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Koniugacja extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'name', 'slug'];

    public function getRouteKeyName()
    {
      return 'slug';
    }
    public function koniugInfs() {
      return $this->hasMany(KoniugInf::class);
    } 

    protected $table = 'koniugacjas';

}
