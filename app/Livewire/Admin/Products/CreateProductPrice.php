<?php

namespace App\Livewire\Admin\Products;

use App\Enums\ProductStatus;
use App\Models\Color;
use App\Models\Guaranty;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Throwable;

class CreateProductPrice extends Component
{
    #[Locked]
    public int $product_id;
    #[Validate('required|integer|min:0')]
    public ?int $main_price = null;
    #[Validate('nullable|integer|min:0|max:100')]
    public ?int $discount = null;
    #[Validate('required|integer|min:0')]
    public ?int $count = null;
    #[Validate('required|integer|min:1')]
    public ?int $max_sell = null;
    #[Validate('required|exists:colors,id')]
    public $color_id;
    #[Validate('required|exists:guaranties,id')]
    public $guaranty_id;

    public $product;
    public $colors;
    public $guaranties;
    public $price;

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->product_id = $product->id;
        $this->colors = Color::query()->pluck('name', 'id');
        $this->guaranties = Guaranty::query()->pluck('name', 'id');
    }

    public function createRow(): void
    {
        $this->validate();
        $exists = ProductPrice::query()
            ->where('product_id', $this->product_id)
            ->where('color_id', $this->color_id)
            ->where('guaranty_id', $this->guaranty_id)
            ->exists();
        if ($exists) {
            LivewireAlert::title('خطا')
                ->text('برای این محصول این رنگ و گارانتی ثبت شده')
                ->error()
                ->timer(null)
                ->withConfirmButton('باشه')
                ->show();
            return;
        }
        try {
            DB::transaction(function () {
                $product = Product::query()->lockForUpdate()->findOrFail($this->product_id);
                $discount = $this->discount ?? 0;
                $finalPrice = (int) round($this->main_price - ($this->main_price * $discount / 100));
                $currentPrice = (int) round($product->price - ($product->price * $product->discount / 100));
                ProductPrice::query()->create([
                    'main_price'  => $this->main_price,
                    'price'       => $finalPrice,
                    'discount'    => $discount,
                    'count'       => $this->count,
                    'max_sell'    => $this->max_sell,
                    'status'      => ProductStatus::Active->value,
                    'product_id'  => $product->id,
                    'color_id'    => $this->color_id,
                    'guaranty_id' => $this->guaranty_id,
                ]);
                $product->colors()->syncWithoutDetaching([$this->color_id]);
                $product->guaranties()->syncWithoutDetaching([$this->guaranty_id]);
                if (!$product->price || $finalPrice < $currentPrice) {
                    $product->update([
                        'price'    => $this->main_price,
                        'discount' => $discount,
                        'count'    => $this->count,
                        'max_sell' => $this->max_sell,
                    ]);
                }
            });
        } catch (Throwable $e) {
            report($e);
            LivewireAlert::title('خطا')
                ->text('ایجاد تنوع محصول با خطا مواجه شد.')
                ->error()
                ->timer(null)
                ->withConfirmButton('باشه')
                ->show();
            return;
        }
        LivewireAlert::title('تنوع محصول ایجاد شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->onConfirm('goToPrices')
            ->onDismiss('goToPrices')
            ->show();
    }

    public function goToPrices(): void
    {
        $this->redirectRoute('admin.product.prices', $this->product->id);
    }

    #[Layout('admin.master', ['title' => 'ایجاد تنوع محصول'])]
    public function render(): view
    {
        return view('livewire.admin.products.create-product-price');
    }
}
