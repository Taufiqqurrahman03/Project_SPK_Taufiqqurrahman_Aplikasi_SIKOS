<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
 * Get the user's profile image for AdminLTE sidebar.
 *
 * @return string
 */
public function adminlte_image()
{
    // Kembalikan URL gambar default (dari Gravatar atau gambar statis)
    return 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($this->email))) . '?s=160';
}

/**
 * Get the user's profile description for AdminLTE sidebar.
 *
 * @return string
 */
public function adminlte_desc()
{
    return $this->role ?? 'Member';
}

/**
 * Get the user's profile URL for AdminLTE sidebar.
 *
 * @return string
 */
public function adminlte_profile_url()
{
    return '#'; // bisa diarahkan ke halaman profil nantinya
}
}
