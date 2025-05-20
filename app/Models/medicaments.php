<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\models\user;

class medicaments extends Model
{
    use HasFactory;
    protected $fillable = [
        'supplier_id',
        'nom',
        'description',
        'prix',
        'photo',
        'quantite',
        'categorie',
        'manufacture',
        'expiration_date',
    ];
  public function supplier()
{
    return $this->belongsTo(User::class, 'supplier_id');
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'supplier_id');
}

    
}
