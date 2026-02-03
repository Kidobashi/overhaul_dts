<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentClassification extends Model
{
    use HasFactory;

    protected $table='document_classification';

    protected $fillable = [
        'id',
        'name',
        'status',
        'updated_at',
        'createad_at',
    ];
}
