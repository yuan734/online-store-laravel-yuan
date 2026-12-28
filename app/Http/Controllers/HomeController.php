<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $viewData = [];

        $viewData["title"] = "Home Page - Online Store";

        return view('home.index')
            ->with("viewData", $viewData);
    }


    public function about()
    {
        return view('home.about', [
            "title" => "About Us - Online Store",
            "subtitle" => "About Us",
            "description" => "Toko Yuan merupakan toko online yang menyediakan berbagai produk berkualitas dengan pelayanan terbaik.",
            "author" => "Developed by Yuan"
        ]);
    }
}
