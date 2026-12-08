<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    // Kolom yang boleh diisi melalui Image::create() atau $image->update()
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'features',
        'is_favorite',
    ];

    // "features" disimpan sebagai JSON tetapi dibaca sebagai array di PHP.
    // "is_favorite" disimpan sebagai 0/1 tetapi dibaca sebagai true/false.
    protected function casts(): array
    {
        return [
            'features'    => 'array',
            'is_favorite' => 'boolean',
        ];
    }
}
