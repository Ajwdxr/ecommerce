<?php

namespace App\Controllers\Admin;


use App\Controllers\Controller;
use App\Models\Category;
use App\Helpers\Validator;

/**
 * Admin Category Controller
 */
class CategoryController extends Controller
{

    public function __construct()
    {
        $this->requireAdmin();
    }

    /**
     * List all categories
     */
    public function index(): void
    {
        $categories = Category::all(false); // Include inactive

        $this->adminView('categories.index', [
            'categories' => $categories,
            'pageTitle' => 'Manage Categories'
        ]);
    }

    /**
     * Create category form
     */
    public function create(): void
    {
        $this->adminView('categories.create', [
            'pageTitle' => 'Add Category'
        ]);
    }

    /**
     * Store new category
     */
    public function store(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator->required('name')->min('name', 2)->max('name', 255);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            flash('old', $_POST);
            redirect('admin/categories/create');
        }

        $slug = slug($this->input('name'));
        $existing = Category::findBySlug($slug);
        if ($existing) {
            $slug .= '-' . time();
        }

        Category::create([
            'name' => $this->input('name'),
            'slug' => $slug,
            'description' => $this->input('description'),
            'is_active' => isset($_POST['is_active'])
        ]);

        flash('success', 'Category created successfully!');
        redirect('admin/categories');
    }

    /**
     * Edit category form
     */
    public function edit(): void
    {
        $id = (int)$this->query('id');
        $category = Category::find($id);

        if (!$category) {
            flash('error', 'Category not found');
            redirect('admin/categories');
        }

        $this->adminView('categories.edit', [
            'category' => $category,
            'pageTitle' => 'Edit Category'
        ]);
    }

    /**
     * Update category
     */
    public function update(): void
    {
        $this->validateCsrf();

        $id = (int)$this->input('id');
        $category = Category::find($id);

        if (!$category) {
            flash('error', 'Category not found');
            redirect('admin/categories');
        }

        $validator = new Validator($_POST);
        $validator->required('name')->min('name', 2)->max('name', 255);

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect('admin/categories/edit?id=' . $id);
        }

        $slug = $category['slug'];
        if ($this->input('name') !== $category['name']) {
            $slug = slug($this->input('name'));
            $existing = Category::findBySlug($slug);
            if ($existing && $existing['id'] !== $id) {
                $slug .= '-' . time();
            }
        }

        Category::update($id, [
            'name' => $this->input('name'),
            'slug' => $slug,
            'description' => $this->input('description'),
            'is_active' => isset($_POST['is_active'])
        ]);

        flash('success', 'Category updated successfully!');
        redirect('admin/categories');
    }

    /**
     * Delete category
     */
    public function delete(): void
    {
        $this->validateCsrf();

        $id = (int)$this->input('id');

        if (Category::delete($id)) {
            flash('success', 'Category deleted successfully!');
        } else {
            flash('error', 'Cannot delete category with products');
        }

        redirect('admin/categories');
    }
}
