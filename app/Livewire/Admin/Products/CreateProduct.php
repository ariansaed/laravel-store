<?php

namespace App\Livewire\Admin\Products;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CreateProduct extends Component
{
    use  WithFileUploads;
    // فیلدهای اصلی (اجباری)
    #[Validate('required|string|max:255|unique:products,name')]
    public string $name = '';

    #[Validate('required|string|max:255|unique:products,e_name')]
    public string $e_name = '';

    #[Validate('required|string|max:5000')]
    public string $description = '';

    // فیلدهای عددی (اختیاری - با sometimes|nullable)
    #[Validate('nullable|integer|min:0')]
    public ?int $price = null;

    #[Validate('sometimes|nullable|integer|min:0')]
    public ?int $discount = null;

    #[Validate('sometimes|nullable|integer|min:0')]
    public ?int $count = null;

    #[Validate('sometimes|nullable|integer|min:0')]
    public ?int $max_sell = null;

    // روابط (اجباری)
    #[Validate('required|exists:categories,id')]
    public ?int $category_id = null;

    #[Validate('required|exists:brands,id')]
    public ?int $brand_id = null;

    // تصویر (اجباری)
    #[Validate('required|image|mimes:jpeg,jpg,png|max:2048')]
    public ?TemporaryUploadedFile $image = null;


    public function createRow(): void
    {
        $this->validate();
        $imageName = $this->image->hashName();
        $imagePath = 'images/products/' . $imageName;
        try {
            DB::transaction(function () use ($imageName) {
                Product::query()->create([
                    'name'        => $this->name,
                    'e_name'      => $this->e_name,
                    'slug' => make_unique_slug($this->e_name, Product::class),
                    'price'       => $this->price,
                    'discount'    => $this->discount ?: 0,
                    'count'       => $this->count,
                    'max_sell'    => $this->max_sell,
                    'image'       => $imageName,
                    'description' => $this->description,
                    'status'      => ProductStatus::Active->value,
                    'category_id' => $this->category_id,
                    'brand_id'    => $this->brand_id,
                ]);
                $stored = $this->image->storeAs('images/products', $imageName, 'public');

                if (! $stored) {
                    throw new \RuntimeException('ذخیره‌سازی تصویر محصول با شکست مواجه شد');
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($imagePath);
            report($e);
            LivewireAlert::title('خطا')
                ->text('ایجاد محصول با خطا مواجه شد.')
                ->error()
                ->timer(null)
                ->withConfirmButton('باشه')
                ->show();
            return;
        }
        LivewireAlert::title(' محصول ایجاد شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
        $this->redirectRoute('admin.products.list');
    }

    #[Layout('admin.master', ['title' => 'ایجاد محصول'])]
    public function render(): View
    {
        $categories = Category::query()
            ->where('parent_id', '!=', null)
            ->pluck('name', 'id');
        $brands = Brand::query()->pluck('name', 'id');
        return view(
            'livewire.admin.products.create-product',
            compact('categories', 'brands')
        );
    }
}
