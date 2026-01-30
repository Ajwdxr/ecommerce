<?php

namespace App\Controllers;


use App\Helpers\Auth;
use App\Models\Product;
use App\Models\Category;

/**
 * Home Controller
 */
class HomeController extends Controller
{

    /**
     * Show homepage
     */
    public function index(): void
    {

        $featuredProducts = Product::featured(8);
        $categories = Category::all(true);

        $this->view('home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ]);
    }
}
