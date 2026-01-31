<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IncriptionModel extends Model
{
    protected $table = "inscriptions";

    public function comments(): BelongsTo

    {

        return $this->belongsTo(FormationModel::class, "formation_id");

    }
}
