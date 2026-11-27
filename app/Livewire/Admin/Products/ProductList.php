<?php

namespace App\Livewire\Admin\Products;

use AllowDynamicProperties;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[AllowDynamicProperties]
class ProductList extends Component
{
    use WithPagination;

    public string $search;

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::query()->with('category', 'brand')
            ->paginate(10);
    }

    #[On('destroy-product')]
    public function destroyRow(int $product_id): void
    {
        try {
            $product = Product::findOrFail($product_id);
            $product->delete();
        } catch (ModelNotFoundException) {
            session()->flash('error', 'این محصول پیدا نشد؛ ممکن است قبلاً حذف شده باشد.');
            return;
        } catch (Throwable $e) {
            report($e);
            session()->flash('error', 'حذف محصول با خطا مواجه شد. لطفاً دوباره تلاش کنید.');
            return;
        }
        session()->flash('success', 'محصول به سطل زباله منتقل شد.');
    }

    public function searchData(): void
    {
        try {
            $this->products = Product::query()
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('e_name', 'like', '%' . $this->search . '%');
                })
                ->with('category', 'brand')
                ->paginate(10);
        } catch (Throwable $e) {
            report($e);
            session()->flash('error', 'خطا در جست جو ');
        }
    }

    #[Layout('admin.master', ['title' => 'لیست محصولات '])]
    public function render(): View
    {
        return view('livewire.admin.products.product-list');
    }
}
