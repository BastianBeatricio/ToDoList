<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    // Mengunci nama tabel yang ada di database
    protected $table = 'todos';

    // Mendaftarkan kolom yang boleh diisi data oleh Bastian
    protected $fillable = [
        'task_name',
        'is_completed',
    ];
}