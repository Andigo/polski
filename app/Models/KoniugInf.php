<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoniugInf extends Model
{
    use HasFactory;

    protected $fillable = ['koniugacja_id', 'czas_id', 'table1', 'table2', 'table3', 'table4', 'table5', 'table6', 'table_type', 'note', 'example', 'important'];

    public function time(){
        return $this->belongsTo(Time::class);
    }

    public function koniugacja(){
        return $this->belongsTo(Koniugacja::class);
    }
}
