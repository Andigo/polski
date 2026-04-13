<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SprawaInf extends Model
{
    use HasFactory;

    protected $fillable = ['sprawa_id', 'object_id', 'table1', 'table2', 'table3', 'table4', 'table5', 'table6', 'table_type', 'note', 'example', 'important'];

    public function object(){
        return $this->belongsTo(SprawaObj::class);
    }

    public function sprawa(){
        return $this->belongsTo(Sprawa::class);
    }

}
