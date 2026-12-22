<?php

namespace App\Livewire\Admin\Products;

use AllowDynamicProperties;
use App\Models\Product;
use App\Models\ProductPrice;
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
class ProductPrices extends Component
{
    use WithPagination;

    public $product;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    #[Computed]
    public function productPrices(): LengthAwarePaginator
    {
        return ProductPrice::query()
            ->where('product_id', $this->product->id)
            ->paginate(10);
    }

    #[On('destroy-product-price')]
    public function destroyRow(int $product_price_id): void
    {
        ProductPrice::destroy($product_price_id);
    }

    #[Layout('admin.master', ['title' => 'لیست تنوع محصول '])]
    public function render(): view
    {
        return view('livewire.admin.products.product-prices');
    }
}
