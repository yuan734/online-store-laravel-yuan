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
        'balance'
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

    // Mengambil role pengguna
    public function getRole()
    {
        return $this->attributes['role'];
    }

    // Mengubah role pengguna
    public function setRole($role)
    {
        $this->attributes['role'] = $role;
    }

    // Mengambil saldo pengguna
    public function getBalance()
    {
        return $this->attributes['balance'];
    }

    // Mengubah saldo pengguna
    public function setBalance($balance)
    {
        $this->attributes['balance'] = $balance;
    }

    
    // ======================================
    // RELASI KE ORDERS - CHAPTER 26
    // ======================================

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getOrders()
    {
        return $this->orders;
    }

    public function setOrders($orders)
    {
        $this->orders = $orders;
    }

}
