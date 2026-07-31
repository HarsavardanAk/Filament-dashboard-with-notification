<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'member_id', // optional if you want to link posts to a member user
    ];
}
