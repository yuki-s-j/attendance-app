<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'new_clock_in',
        'new_clock_out',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
