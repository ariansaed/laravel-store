<?php

namespace App\Livewire\Admin\Products;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class EditProduct extends Component
{
    use  WithFileUploads;

    // فیلدهای اصلی (اجباری)
    public string $name = '';
    public string $e_name = '';
    public string $description = '';
    public ?int $price = null;
    public ?int $discount = null;
    public ?int $count = null;
    public ?int $max_sell = null;

    // روابط (اجباری)
    #[Validate('required|exists:categories,id')]
    public ?int $category_id = null;

    #[Validate('required|exists:brands,id')]
    public ?int $brand_id = null;

    // تصویر (اجباری)

    public  $image;
    public ?string $currentImage = null;

    public $product;

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->e_name = $product->e_name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->discount = $product->discount;
        $this->count = $product->count;
        $this->max_sell = $product->max_sell;
        $this->category_id = $product->category_id;
        $this->brand_id = $product->brand_id;
        $this->currentImage = $product->image;
    }

    public function updateRow(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')->ignore($this->product->id)
            ],
            'e_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'e_name')->ignore($this->product->id)
            ],
            'price' => 'nullable|integer|min:0',
            'discount' => 'nullable|integer|min:0',
            'count' => 'required|integer|min:0',
            'max_sell' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
        ]);
        $newImageName = $this->image?->hashName();
        $oldImageName = $this->product->image;
        try {
            DB::transaction(function () use ($newImageName) {
                $this->product->update([
                    'name' => $this->name,
                    'e_name' => $this->e_name,
                    'slug' => make_unique_slug($this->e_name, Product::class),
                    'price' => $this->price,
                    'discount' => $this->discount ?? 0,
                    'count' => $this->count,
                    'max_sell' => $this->max_sell,
                    'image' => $newImageName ?? $this->product->image,
                    'description' => $this->description,
                    'category_id' => $this->category_id,
                    'brand_id' => $this->brand_id,
                ]);
                if ($this->image) {
                    $this->image->storeAs('images/products', $newImageName, 'public');
                }
            });
        } catch (Throwable $e) {
            report($e);
            if ($newImageName) {
                Storage::disk('public')->delete('images/products/' . $newImageName);
            }
            session()->flash('error', 'ویرایش محصول با خطا مواجه شد.');
            return;
        }
        // Delete the old image only after everything succeeded
        if ($newImageName && $oldImageName) {
            Storage::disk('public')->delete('images/products/' . $oldImageName);
        }
        session()->flash('success', 'محصول ویرایش شد!');
        $this->redirectRoute('admin.products.list');
    }

    #[Layout('admin.master', ['title' => 'ویرایش محصول'])]
    public function render(): view
    {
        $categories = Category::query()
            ->where('parent_id', '!=', null)
            ->pluck('name', 'id');
        $brands = Brand::query()->pluck('name', 'id');
        return view(
            'livewire.admin.products.edit-product',
            compact('categories', 'brands')
        );
    }
}
