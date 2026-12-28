<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CategoryAttributes extends Component
{
    #[Validate('required')]
    public string $name;
    public $editIndex;
    public Category $category;

    public function createRow(): void
    {
        $this->validate();
        CategoryAttribute::query()->create([
            'name' => $this->name,
            'category_id' => $this->category->id,
        ]);
        LivewireAlert::title(' ویژگی دسته بندی ایجاد شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
        $this->reset();
    }

    public function editRow(int $id): void
    {
        $this->editIndex = $id;
        $categoryAttribute = CategoryAttribute::query()->findOrFail($id);
        $this->name = $categoryAttribute->name;

    }

    public function updateRow(): void
    {
        $this->validate();
        CategoryAttribute::query()->findOrFail($this->editIndex)->update([
            'name' => $this->name,
        ]);
        LivewireAlert::title(' ویژگی دسته بندی ویرایش شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
        $this->reset();
    }
    #[On('destroy-category-Attribute')]
    public function destroyRow(int $category_Attribute_id): void
    {
        Category::destroy($category_Attribute_id);
    }
    #[Computed]
    public function categoryAttributes(): LengthAwarePaginator
    {
        return CategoryAttribute::query()->paginate(10);
    }

    #[Layout('admin.master', ['title' => 'لیست ویژگی دسته بندی ها'])]
    public function render(): view
    {
        $categories = Category::getCategories();
        return view('livewire.admin.categories.category-attributes', compact('categories'));
    }
}
