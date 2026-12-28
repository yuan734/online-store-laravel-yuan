<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Item;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // ======================================
    // MENAMPILKAN KERANJANG BELANJA
    // ======================================

    public function index(Request $request)
    {
        $total = 0;
        $productsInCart = [];

        $productsInSession = $request->session()->get('products', []);

        if (!empty($productsInSession)) {
            $productsInCart = Product::findMany(
                array_keys($productsInSession)
            );

            $total = Product::sumPricesByQuantities(
                $productsInCart,
                $productsInSession
            );
        }

        $viewData = [];
        $viewData["title"] = "Cart - Toko Yuan";
        $viewData["subtitle"] = "Shopping Cart";
        $viewData["total"] = $total;
        $viewData["products"] = $productsInCart;

        return view('cart.index')->with("viewData", $viewData);
    }

    // ======================================
    // MENAMBAHKAN PRODUK KE KERANJANG
    // ======================================

    public function add(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($id);

        $products = $request->session()->get('products', []);

        $products[$product->getId()] = (int) $request->input('quantity');

        $request->session()->put('products', $products);

        return redirect()->route('cart.index');
    }

    // ======================================
    // MENGOSONGKAN KERANJANG BELANJA
    // ======================================

    public function delete(Request $request)
    {
        $request->session()->forget('products');

        return back();
    }

    // ======================================
    // PEMBELIAN PRODUK - CHAPTER 27
    // ======================================

    public function purchase(Request $request)
    {
        // Mengambil produk dari session
        $productsInSession = $request->session()->get('products', []);

        // Jika keranjang kosong
        if (empty($productsInSession)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        // Menjalankan pembelian dalam transaksi database
        $result = DB::transaction(function () use ($productsInSession) {

            // Mengambil pengguna yang sedang login
            // dan mengunci saldo selama transaksi
            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil daftar produk dari database
            $productsInCart = Product::findMany(
                array_keys($productsInSession)
            );

            // Memastikan semua produk masih tersedia
            if ($productsInCart->count() !== count($productsInSession)) {
                return [
                    'error' => 'Ada produk yang sudah tidak tersedia.'
                ];
            }

            // Menghitung total pembelian
            $total = 0;

            foreach ($productsInCart as $product) {
                $quantity = filter_var(
                    $productsInSession[$product->getId()],
                    FILTER_VALIDATE_INT
                );

                if ($quantity === false || $quantity < 1 || $quantity > 10) {
                    return [
                        'error' => 'Jumlah produk tidak valid.'
                    ];
                }

                $total += $product->getPrice() * $quantity;
            }

            // Memeriksa saldo pelanggan
            if ($user->getBalance() < $total) {
                return [
                    'error' => 'Saldo tidak mencukupi untuk pembelian ini.'
                ];
            }

            // Membuat pesanan baru
            $order = new Order();

            $order->setUserId($user->id);
            $order->setTotal($total);

            $order->save();

            // Menyimpan setiap produk sebagai Item
            foreach ($productsInCart as $product) {

                $quantity = (int) $productsInSession[$product->getId()];

                $item = new Item();

                $item->setQuantity($quantity);
                $item->setPrice($product->getPrice());
                $item->setProductId($product->getId());
                $item->setOrderId($order->getId());

                $item->save();
            }

            // Mengurangi saldo pengguna
            $newBalance = $user->getBalance() - $total;

            $user->setBalance($newBalance);
            $user->save();

            return [
                'order' => $order
            ];
        });

        // Jika pembelian gagal, kembali ke keranjang
        if (isset($result['error'])) {
            return redirect()->route('cart.index')
                ->with('error', $result['error']);
        }

        // Menghapus keranjang setelah transaksi berhasil
        $request->session()->forget('products');

        // Mengirim informasi pesanan ke halaman sukses
        $viewData = [];
        $viewData["title"] = "Purchase - Toko Yuan";
        $viewData["subtitle"] = "Purchase Status";
        $viewData["order"] = $result['order'];

        return view('cart.purchase')->with("viewData", $viewData);
    }
}
