<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * ORDER ATTRIBUTES
     *
     * id         - ID pesanan
     * total      - Total harga pesanan
     * user_id    - ID pengguna yang membeli
     * created_at - Tanggal pembuatan pesanan
     * updated_at - Tanggal pembaruan pesanan
     *
     * user  - Pengguna yang memiliki pesanan
     * items - Daftar item dalam pesanan
     */

    // ======================================
    // VALIDASI PESANAN
    // ======================================

    public static function validate($request)
    {
        $request->validate([
            "total" => "required|numeric",
            "user_id" => "required|exists:users,id",
        ]);
    }

    // ======================================
    // ID
    // ======================================

    public function getId()
    {
        return $this->attributes['id'];
    }

    public function setId($id)
    {
        $this->attributes['id'] = $id;
    }

    // ======================================
    // TOTAL
    // ======================================

    public function getTotal()
    {
        return $this->attributes['total'];
    }

    public function setTotal($total)
    {
        $this->attributes['total'] = $total;
    }

    // ======================================
    // USER ID
    // ======================================

    public function getUserId()
    {
        return $this->attributes['user_id'];
    }

    public function setUserId($userId)
    {
        $this->attributes['user_id'] = $userId;
    }

    // ======================================
    // CREATED AT
    // ======================================

    public function getCreatedAt()
    {
        return $this->attributes['created_at'];
    }

    public function setCreatedAt($createdAt)
    {
        $this->attributes['created_at'] = $createdAt;
    }

    // ======================================
    // UPDATED AT
    // ======================================

    public function getUpdatedAt()
    {
        return $this->attributes['updated_at'];
    }

    public function setUpdatedAt($updatedAt)
    {
        $this->attributes['updated_at'] = $updatedAt;
    }

    // ======================================
    // RELASI KE USER
    // ======================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getUser()
    {
        return $this->user;
    }

    public function setUser($user)
    {
        $this->user = $user;
    }

    // ======================================
    // RELASI KE ITEMS
    // ======================================

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function getItems()
    {
        return $this->items;
    }

    public function setItems($items)
    {
        $this->items = $items;
    }
}
