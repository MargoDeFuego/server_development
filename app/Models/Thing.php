<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Thing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'wrnt',
        'master_id',
    ];

    // Хозяин вещи
    public function master()
    {
        return $this->belongsTo(User::class, 'master_id');
    }

    // Кому и где передана
    public function uses()
    {
        return $this->hasMany(UseRecord::class);
    }


public function currentUse()
{
    // “текущее” состояние вещи (последняя запись use_records)
    return $this->hasOne(UseRecord::class)->latestOfMany();
}

}


