<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseAdminController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->getWithProductCounts();

        return $this->render('admin/categories/index', [
            'pageTitle'  => 'Categories — Admin',
            'activeMenu' => 'categories',
            'categories' => $categories,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'       => 'required|min_length[2]|max_length[120]',
            'sort_order' => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $name  = trim((string) $this->request->getPost('name'));
        $model = new CategoryModel();
        $base  = trim(strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)), '-');
        $slug  = $base ?: 'category';
        $i     = 1;
        while ($model->where('slug', $slug)->first()) {
            $slug = $base . '-' . $i++;
        }

        $model->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Category created.');
    }

    public function update(int $id)
    {
        $model = new CategoryModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/categories')->with('error', 'Category not found.');
        }

        $rules = [
            'name'       => 'required|min_length[2]|max_length[120]',
            'sort_order' => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model->update($id, [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Category updated.');
    }

    public function delete(int $id)
    {
        $linked = (new ProductModel())->where('category_id', $id)->countAllResults();
        if ($linked > 0) {
            return redirect()->to('/admin/categories')->with('error', "Cannot delete category: {$linked} product(s) are assigned to it.");
        }

        (new CategoryModel())->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Category deleted.');
    }
}
