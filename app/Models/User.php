<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\ResetPasswordNotification;



class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'userName',
        'firstName',
        'lastName',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token, $this->email));
}


public function sendEmailVerificationNotification()
{
    $this->notify(new VerifyEmailNotification());
}


public function domain(){

    return $this->belongsTo(Domain::class, 'domain_id', 'id');
}

// public function groups()
// {
//     return $this->hasMany(GroupHasUser::class, 'user_id', 'id');

 

// }

public function groups()
{
    return $this->belongsToMany(Group::class, 'relation_groups_users', 'user_id', 'group_id');
}

//tutorTutoring 
public function tutorTutorings()
{
    return $this->hasMany(TutorTutoring::class, 'user_id', 'id');

}public function tutorHasApplied()
{
    return $this->hasMany(TutorRequestHasApply::class, 'user_id');
}

}

