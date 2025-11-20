<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'level',
        'features',
        'status',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function isEnrolledBy($userId)
    {
        return $this->enrollments()->where('user_id', $userId)->exists();
    }
}
