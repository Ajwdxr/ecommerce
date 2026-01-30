<?php

namespace App\Controllers\Admin;


use App\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Helpers\Validator;

/**
 * Admin Product Controller
 */
class ProductController extends Controller
{

    public function __construct()
    {
        $this->requireAdmin();
    }

    /**
     * List all products
     */
    public function index(): void
    {
        $page = (int)($this->query('page') ?? 1);
        $filters = [
            'search' => $this->query('search'),
            'category_id' => $this->query('category'),
            'status' => $this->query('status')
        ];

        // Admin can see all statuses
        if (empty($filters['status'])) {
            unset($filters['status']);
        }

        $products = Product::paginate($page, 20, $filters);
        $categories = Category::dropdown();

        $this->adminView('products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $filters,
            'pageTitle' => 'Manage Products'
        ]);
    }

    /**
     * Create product form
     */
    public function create(): void
    {
        $categories = Category::dropdown();

        $this->adminView('products.create', [
            'categories' => $categories,
            'pageTitle' => 'Add New Product'
        ]);
    }

    /**
     * Store new product
     */
    public function store(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator
            ->required('name')->min('name', 2)->max('name', 255)
            ->required('price')->numeric('price')->minValue('price', 0)
            ->required('stock')->numeric('stock')->minValue('stock', 0);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            flash('old', $_POST);
            redirect('admin/products/create');
        }

        // Generate unique slug
        $slug = slug($this->input('name'));
        $existingSlug = Product::findBySlug($slug);
        if ($existingSlug) {
            $slug .= '-' . time();
        }

        $productId = Product::create([
            'name' => $this->input('name'),
            'slug' => $slug,
            'description' => $this->input('description'),
            'short_description' => $this->input('short_description'),
            'price' => $this->input('price'),
            'sale_price' => $this->input('sale_price') ?: null,
            'cost_price' => $this->input('cost_price') ?: null,
            'stock' => $this->input('stock'),
            'sku' => $this->input('sku') ?: null,
            'category_id' => $this->input('category_id') ?: null,
            'status' => $this->input('status') ?? 'draft',
            'weight' => $this->input('weight') ?: null,
            'is_featured' => isset($_POST['is_featured'])
        ]);

        // Handle image upload
        if (!empty($_FILES['images']['name'][0])) {
            $this->handleImageUploads($productId);
        }

        flash('success', 'Product created successfully!');
        redirect('admin/products');
    }

    /**
     * Edit product form
     */
    public function edit(): void
    {
        $id = (int)$this->query('id');
        $product = Product::find($id);

        if (!$product) {
            flash('error', 'Product not found');
            redirect('admin/products');
        }

        $categories = Category::dropdown();
        $images = Product::getImages($id);

        $this->adminView('products.edit', [
            'product' => $product,
            'categories' => $categories,
            'images' => $images,
            'pageTitle' => 'Edit Product'
        ]);
    }

    /**
     * Update product
     */
    public function update(): void
    {
        $this->validateCsrf();

        $id = (int)$this->input('id');
        $product = Product::find($id);

        if (!$product) {
            flash('error', 'Product not found');
            redirect('admin/products');
        }

        $validator = new Validator($_POST);
        $validator
            ->required('name')->min('name', 2)->max('name', 255)
            ->required('price')->numeric('price')->minValue('price', 0)
            ->required('stock')->numeric('stock')->minValue('stock', 0);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect('admin/products/edit?id=' . $id);
        }

        // Check if name changed and update slug
        $slug = $product['slug'];
        if ($this->input('name') !== $product['name']) {
            $slug = slug($this->input('name'));
            $existingSlug = Product::findBySlug($slug);
            if ($existingSlug && $existingSlug['id'] !== $id) {
                $slug .= '-' . time();
            }
        }

        Product::update($id, [
            'name' => $this->input('name'),
            'slug' => $slug,
            'description' => $this->input('description'),
            'short_description' => $this->input('short_description'),
            'price' => $this->input('price'),
            'sale_price' => $this->input('sale_price') ?: null,
            'cost_price' => $this->input('cost_price') ?: null,
            'stock' => $this->input('stock'),
            'sku' => $this->input('sku') ?: null,
            'category_id' => $this->input('category_id') ?: null,
            'status' => $this->input('status') ?? 'draft',
            'weight' => $this->input('weight') ?: null,
            'is_featured' => isset($_POST['is_featured'])
        ]);

        // Handle new image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $this->handleImageUploads($id);
        }

        flash('success', 'Product updated successfully!');
        redirect('admin/products');
    }

    /**
     * Delete product
     */
    public function delete(): void
    {
        $this->validateCsrf();

        $id = (int)$this->input('id');

        if (Product::delete($id)) {
            flash('success', 'Product deleted successfully!');
        } else {
            flash('error', 'Failed to delete product');
        }

        redirect('admin/products');
    }

    /**
     * Upload product image (AJAX)
     */
    public function uploadImage(): void
    {
        $productId = (int)$this->input('product_id');

        if (!$productId) {
            $this->json(['error' => 'Product ID required'], 400);
        }

        $imageUrl = $this->uploadFile('image', 'products');

        if ($imageUrl) {
            $imageId = Product::addImage($productId, $imageUrl, false);
            $this->json(['success' => true, 'id' => $imageId, 'url' => upload($imageUrl)]);
        }

        $this->json(['error' => 'Upload failed'], 400);
    }

    /**
     * Delete product image (AJAX)
     */
    public function deleteImage(): void
    {
        $imageId = (int)$this->input('image_id');

        if (Product::deleteImage($imageId)) {
            $this->json(['success' => true]);
        }

        $this->json(['error' => 'Delete failed'], 400);
    }

    /**
     * Handle multiple image uploads
     * @param int $productId
     */
    private function handleImageUploads(int $productId): void
    {
        $files = $_FILES['images'];
        $uploadCount = count($files['name']);

        // Check if this is the first image (make it primary)
        $existingImages = Product::getImages($productId);
        $isPrimary = empty($existingImages);

        for ($i = 0; $i < $uploadCount; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                // Validate file
                if (!in_array($files['type'][$i], ALLOWED_IMAGE_TYPES)) {
                    continue;
                }
                if ($files['size'][$i] > MAX_FILE_SIZE) {
                    continue;
                }

                // Generate filename
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $filename = uniqid() . '_' . time() . '.' . $ext;

                // Create directory
                $uploadDir = UPLOAD_PATH . '/products';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Move file
                $filepath = $uploadDir . '/' . $filename;
                if (move_uploaded_file($files['tmp_name'][$i], $filepath)) {
                    Product::addImage($productId, 'products/' . $filename, $isPrimary && $i === 0);
                }
            }
        }
    }
}
