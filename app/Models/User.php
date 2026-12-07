<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Task;

/**
 * Model: User
 * Represents the 'users' database table.
 * Extends Authenticatable to enable Laravel's built-in session authentication (Auth::attempt, Auth::login, etc.).
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Attribute Type Casting:
     * - 'password' => 'hashed': Automatically hashes password strings when assigning them.
     * - 'email_verified_at' => 'datetime': Converts the timestamp into a Carbon datetime instance.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: One-to-Many
     * A single User has many Tasks.
     * Allows: $user->tasks, $user->tasks()->create([...]), etc.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
