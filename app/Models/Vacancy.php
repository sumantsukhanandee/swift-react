<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacancy extends Model
{
    use HasFactory;

    protected $table = "vacancy";
    protected $fillable = ['title', 'description'];

    public function shifts(): HasMany
    {
        return $this->hasMany(Shifts::class);
    }
}
