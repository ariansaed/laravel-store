<?php

namespace App\Livewire\Admin\Products;

use App\Models\gallery;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class GalleryProducts extends Component
{
    use  WithFileUploads;

    public Product $product;
    #[Validate(['images.*' => 'image|max:1024'])]
    public $images = [];

    public function createRow(): void
    {
        if ($this->images) {
            foreach ($this->images as $image) {
                $name = $image->hashName();
                $image->storeAs('images/product_gallery', $name, 'public');
                Gallery::query()->create([
                    'name' => $name,
                    'product_id' => $this->product->id,
                ]);
            }
        }
        LivewireAlert::title(' گالری محصول ایجاد شد!')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
    }

    #[Computed]
    public function galleries(): Collection
    {
        return Gallery::query()->where('product_id', $this->product->id)->get();
    }

    public function RemoveItem($gallery_id): void
    {
        Gallery::destroy($gallery_id);
        LivewireAlert::title(' عکس از گالری حذف شد')
            ->success()
            ->timer(null)
            ->withConfirmButton('باشه')
            ->show();
    }

    #[Layout('admin.master', ['title' => 'ایجاد محصول'])]
    public function render(): view
    {
        return view('livewire.admin.products.gallery-products');
    }
}
