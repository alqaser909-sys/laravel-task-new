<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['name'])]

class Tag extends Model
{
    use HasFactory;
    protected $table = 'tag';
    public function notes():BelongsToMany{
        return $this->belongsToMany(Note::class,'note_tag','tag_id','note_id');
    }
}
