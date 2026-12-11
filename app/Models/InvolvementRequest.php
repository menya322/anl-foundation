<?php

namespace App\Models;

use App\Enums\InvolvementType;
use Illuminate\Database\Eloquent\Model;

class InvolvementRequest extends Model
{
    protected $fillable = ['type', 'name', 'email', 'phone', 'district', 'organisation', 'message', 'status'];

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['type' => InvolvementType::class];
    }
}
