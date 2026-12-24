<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A before/after photo pair on the home page. */
class WorkResult extends Model
{
    protected $fillable = ['title', 'before_path', 'after_path', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
