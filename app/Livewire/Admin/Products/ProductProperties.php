<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Models\ProductProperty;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class ProductProperties extends Component
{
    use WithPagination;

    #[Validate('required')]
    public string $name;
    #[Validate('required|exists:category_attributes,id')]
    public $category_attribute_id = null;
    public $product_id;
    public ?int $editIndex;
    public Product $product;

    public function createRow(): void
    {
        $this->validate();
        ProductProperty::query()->create([
            'name' => $this->name,
            'product_id' => $this->product->id,
            'category_attribute_id' => $this->category_attribute_id,
        ]);
        LivewireAlert::title(' ویژگی محصول ایجاد شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
        $this->reset('name', 'editIndex');
    }

    public function editRow(int $id): void
    {
        $this->editIndex = $id;
        $productProperty = ProductProperty::query()
            ->where('product_id', $this->product->id)
            ->findOrFail($id);
        $this->name = $productProperty->name;

    }

    public function updateRow(): void
    {
        $this->validate();
        ProductProperty::query()
            ->where('product_id', $this->product->id)
            ->findOrFail($this->editIndex)->update([
                'name' => $this->name,
            ]);
        LivewireAlert::title(' ویژگی محصول ویرایش شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
        $this->reset('name', 'editIndex');
    }

    #[On('destroy-product-property')]
    public function destroyRow(int $product_property_id): void
    {
        ProductProperty::query()
            ->where('product_id', $this->product->id)
            ->findOrFail($product_property_id)
            ->delete();
    }

    #[Computed]
    public function productProperties(): LengthAwarePaginator
    {
        return ProductProperty::query()
            ->with('categoryAttribute')
            ->groupBy('category_attribute_id')
            ->where('product_id', $this->product->id)
            ->paginate(10);
    }

    #[Layout('admin.master', ['title' => 'لیست ویژگی محصولات'])]
    public function render(): View
    {
        return view('livewire.admin.products.product-properties');
    }
}
