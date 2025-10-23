<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
        'role',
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

   
    public function loansGiven()
    {
        return $this->hasMany(Loan::class, 'lender_id');
    }

    public function loansTaken()
    {
        return $this->hasMany(Loan::class, 'borrower_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id'); // or appropriate foreign key
    }
    
    public function isLender(): bool
    {
        return $this->role === 'lender';
    }

    public function isBorrower(): bool
    {
        return $this->role === 'borrower';
    }

    // Optional: if you plan to add admin later
    // public function isAdmin(): bool
    // {
    //     return $this->role === 'admin';
    // }




}
