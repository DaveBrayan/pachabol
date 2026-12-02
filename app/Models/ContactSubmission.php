<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    /**
     * Mass-assignable attributes for corporate contact requests.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'empresa',
        'email',
        'telefono',
        'unidad',
        'ciudad',
        'mensaje',
        'ip_address',
    ];
}
