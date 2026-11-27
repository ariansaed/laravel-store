<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class TrashedProductList extends Component
{
    #[computed()]
    public function products(): paginator
    {
        return Product::query()->onlyTrashed()->paginate(10);
    }


    #[On('hard-destroy-product')]
    public function hardDestroyRow(int $product_id): void
    {
        try {
            DB::transaction(function () use ($product_id) {
                $product = Product::onlyTrashed()
                    ->lockForUpdate()
                    ->findOrFail($product_id);
                $product->forceDelete();
            });
        } catch (ModelNotFoundException $e) {
            session()
                ->flash(
                    'error',
                    'این محصول دیگر در سطل زباله نیست؛ ممکن است قبلاً بازیابی یا حذف شده باشد.');
            return;
        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'حذف محصول با خطا مواجه شد. لطفاً دوباره تلاش کنید.');
            return;
        }
        session()->flash('success', 'محصول برای همیشه حذف شد.');
    }

    public function restoreRow(int $product_id): void
    {
        try {
            DB::transaction(function () use ($product_id) {
                $product = Product::onlyTrashed()
                    ->lockForUpdate()
                    ->findOrFail($product_id);

                $product->restore();
            });
        } catch (ModelNotFoundException $e) {
            session()
                ->flash('error',
                'این محصول دیگر در سطل زباله نیست؛ ممکن است قبلاً بازیابی یا برای همیشه حذف شده باشد.');
            return;
        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'بازیابی محصول با خطا مواجه شد. لطفاً دوباره تلاش کنید.');
            return;
        }
        session()->flash('success', 'محصول با موفقیت بازیابی شد.');
    }

    #[Layout('admin.master'), Title('لیست محصولات حذف شده')]
    public function render(): view
    {
        return view('livewire.admin.products.trashed-product-list');
    }
}
