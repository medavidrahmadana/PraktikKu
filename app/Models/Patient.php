<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'nik', 'phone', 'gender', 'birth_date', 'blood_type', 'address', 'notes'])]
class Patient extends Model
{
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }
}
