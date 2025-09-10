<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Post;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    public $timestamps = false;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'age',
        'role',
        'password',
        'city',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // ! Model Events
    protected static function booted(): void
    {
        // hack: Executes automatically when a record is deleted from the Users table
        static::deleted(function($user){
            $user->posts()->delete();
        });
        // static::created(function($user){
        //      After a model is created
        // });
        // static::updated(function($user){
        //      After a model is updated
        // });
        // static::creating(function($user){
        //      Before a model is created
        // });
        // static::updating(function($user){
        //      Before a model is updated
        // });
        // static::saved(function($user){
        //      After a model is either created or updated
        // });
        // static::saving(function($user){
        //      Before a model is either created or updated
        // });
        // static::restoring(function($user){
        //      Before a soft-deleted model is restored.
        // });
        // static::restored(function($user){
        //      After a soft-deleted model is restored.
        // });
        // static::deleting(function($user){
        //      Before a model is deleted.
        // });
        // static::retrieved(function($user){
        //      Triggered when a model is retrieved from the database
        // });
    }

    public function scopeActive($query){
        return $query->with('posts')->whereCity('Lahore')->whereStatus(1);
    }
}
