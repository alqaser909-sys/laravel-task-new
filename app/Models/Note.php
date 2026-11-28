<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Override;

#[Fillable(['user_id','title','content','is_archived'])]
class Note extends Model
{
    #[Override]
    protected function casts(): array
    {
        return [
            'user_id'=> 'integer',
            'is_archived'=>'boolean',
        ];
    }
}
