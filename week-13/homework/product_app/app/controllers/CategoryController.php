<?php
declare(strict_types=1);

final class CategoryController
{
    public function index(): void
    {
        render('categories/index', 'Categories', ['categories' => CategoryModel::all()]);
    }

    public function create(): void
    {
        render('categories/create', 'New category');
    }

    public function edit(string $id): void
    {
        $category = CategoryModel::find((int) $id);
        if ($category === null) {
            $this->missing();
            return;
        }
        render('categories/edit', 'Edit category', compact('category'));
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(string $id): void
    {
        $category = CategoryModel::find((int) $id);
        if ($category === null) {
            $this->missing();
            return;
        }
        $this->save($category);
    }

    public function delete(string $id): void
    {
        if (!CategoryModel::delete((int) $id)) {
            $this->missing();
            return;
        }
        flash('success', 'Category deleted. Its products are now uncategorized.');
        redirect('/categories');
    }

    private function save(?array $category): void
    {
        $name = trim(input($_POST, 'name'));
        $description = trim(input($_POST, 'description'));
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Enter a category name of up to 100 characters.';
        }
        if (mb_strlen($description) > 5000) {
            $errors[] = 'Use at most 5,000 characters for the description.';
        }
        if ($errors) {
            render($category ? 'categories/edit' : 'categories/create',
                $category ? 'Edit category' : 'New category',
                compact('category', 'name', 'description', 'errors'), 422);
            return;
        }
        if ($category === null) {
            CategoryModel::create($name, $description);
            flash('success', 'Category created.');
        } else {
            CategoryModel::update((int) $category['id'], $name, $description);
            flash('success', 'Category updated.');
        }
        redirect('/categories');
    }

    private function missing(): void
    {
        render('error', 'Category not found', ['message' => 'This category could not be found.'], 404);
    }
}
