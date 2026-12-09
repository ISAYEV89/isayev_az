<?php

namespace App\Modules\Derslikler\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GlossaryTerm extends Model
{
    protected $guarded = [];

    public function textbook(): BelongsTo
    {
        return $this->belongsTo(Textbook::class);
    }
}
