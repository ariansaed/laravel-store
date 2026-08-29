<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class TrashedCategoryList extends Component
{
    use WithPagination;

    #[computed()]
    public function categories(): paginator
    {
        return Category::query()->with('parentCategory')
            ->onlyTrashed()->paginate(10);
    }

    #[on('hard-destroy-category')]
    public function hardDestroyRow(int $category_id): void
    {
        Category::query()->withTrashed()->findOrFail($category_id)->forceDelete();

    }

    public function restoreRow(int $category_id): void
    {
        Category::withTrashed()->findOrFail($category_id)->restore();
    }

    #[Layout('admin.master'), Title('لیست دسته بندی های حذف شده')]
    public function render(): view
    {
        return view('livewire.admin.categories.trashed-category-list');
    }
}
