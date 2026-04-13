<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeletedUser extends Model
{

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id',
        'user_id'
    ];

    public function role() : BelongsTo{
        return $this->belongsTo(Role::class);
    }
}
