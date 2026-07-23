<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'menu_id',
        'full_name',
        'phone',
        'quantity',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
