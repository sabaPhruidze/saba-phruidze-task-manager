<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Task extends Model
{
    use HasFactory;
    use HasTranslations;

    public array $translatable = [
     'name',
     'description',
    ]; //translatable
    protected $guarded = [
     'id',
    ];
    // all input is fill able except id
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }
}
