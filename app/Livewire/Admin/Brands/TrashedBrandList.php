<?php

namespace App\Livewire\Admin\Brands;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class TrashedBrandList extends Component
{
    use WithPagination;

    #[computed()]
    public function brands(): paginator
    {
        return Brand::query()->onlyTrashed()->paginate(10);
    }

    #[on('hard-destroy-brand')]
    public function hardDestroyRow(int $brand_id): void
    {
        Brand::query()->withTrashed()->findOrFail($brand_id)->forceDelete();

    }

    public function restoreRow(int $brand_id): void
    {
        Brand::withTrashed()->findOrFail($brand_id)->restore();
    }

    public function placeholder(): View
    {
        return view('livewire.admin.lazy');
    }

    #[Layout('admin.master'), Title('لیست برند های حذف شده')]
    public function render(): view
    {
        return view('livewire.admin.brands.trashed-brand-list');
    }
}
