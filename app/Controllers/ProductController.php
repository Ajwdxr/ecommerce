<?php

namespace App\Controllers;

require_once APP_PATH . '/Models/Product.php';
require_once APP_PATH . '/Models/Category.php';

use App\Models\Product;
use App\Models\Category;

/**
 * Product Controller (Customer)
 */
class ProductController extends Controller
{

    /**
     * Product listing page
     */
    public function index(): void
    {
        $page = (int)($this->query('page') ?? 1);
        $filters = [
            'search' => $this->query('search'),
            'category_id' => $this->query('category'),
            'min_price' => $this->query('min_price'),
            'max_price' => $this->query('max_price'),
            'sort' => $this->query('sort')
        ];

        $products = Product::paginate($page, ITEMS_PER_PAGE, $filters);
        $categories = Category::all();

        $this->view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $filters,
            'pageTitle' => 'Products'
        ]);
    }

    /**
     * Product detail page
     */
    public function show(): void
    {
        $slug = $this->query('slug');

        if (!$slug) {
            redirect('products');
        }

        $product = Product::findBySlug($slug);

        if (!$product || $product['status'] !== 'active') {
            http_response_code(404);
            require_once APP_PATH . '/Views/errors/404.php';
            exit;
        }

        // Get product images
        $images = Product::getImages($product['id']);

        // Get related products (same category)
        $relatedProducts = [];
        if ($product['category_id']) {
            $relatedProducts = Product::byCategory($product['category_id'], 4);
            // Remove current product from related
            $relatedProducts = array_filter($relatedProducts, fn($p) => $p['id'] !== $product['id']);
        }

        // Increment view count
        query("UPDATE products SET views = views + 1 WHERE id = ?", [$product['id']]);

        $this->view('products.show', [
            'product' => $product,
            'images' => $images,
            'relatedProducts' => $relatedProducts,
            'pageTitle' => $product['name']
        ]);
    }

    /**
     * Search products
     */
    public function search(): void
    {
        $query = $this->query('q');

        if (isAjax()) {
            $results = Product::search($query, 5);
            $this->json(['results' => $results]);
        }

        // Regular search - redirect to products with search filter
        redirect('products?search=' . urlencode($query));
    }

    /**
     * Products by category
     */
    public function category(): void
    {
        $slug = $this->query('slug');

        if (!$slug) {
            redirect('products');
        }

        $category = Category::findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            require_once APP_PATH . '/Views/errors/404.php';
            exit;
        }

        $page = (int)($this->query('page') ?? 1);
        $filters = [
            'category_id' => $category['id'],
            'sort' => $this->query('sort')
        ];

        $products = Product::paginate($page, ITEMS_PER_PAGE, $filters);
        $categories = Category::all();

        $this->view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $category,
            'filters' => $filters,
            'pageTitle' => $category['name']
        ]);
    }
}
