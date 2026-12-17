<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bigram extends Model
{
    //
    protected $table = 'bigrams';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'bigram'
    ];
}
