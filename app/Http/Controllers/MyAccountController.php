<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class MyAccountController extends Controller
{
    // ======================================
    // RIWAYAT PESANAN - CHAPTER 28
    // ======================================

    public function orders()
    {
        // Menyiapkan data halaman
        $viewData = [];

        $viewData["title"] = "My Orders - Toko Yuan";
        $viewData["subtitle"] = "My Orders";

        // Mengambil pesanan milik pengguna yang login
        // menggunakan Eager Loading
        $viewData["orders"] = Order::with(['items.product'])
            ->where('user_id', Auth::id())
            ->get();

        // Menampilkan halaman riwayat pesanan
        return view('myaccount.orders')
            ->with("viewData", $viewData);
    }
}
