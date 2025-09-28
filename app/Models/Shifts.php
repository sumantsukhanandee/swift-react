<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shifts extends Model
{
    use HasFactory;

    protected $table = "shifts";

    protected $fillable = ['vacancy_id', 'date', 'start_time', 'end_time', 'price', 'type'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }
}
