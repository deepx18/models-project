<?php

namespace App\Models;

use Dom\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormationModel extends Model
{
    protected $table = "formations";

    public function comments(): HasMany

    {

        return $this->hasMany(Comment::class);

    }
}
