<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
   
  protected $table = 'scores';
   
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}