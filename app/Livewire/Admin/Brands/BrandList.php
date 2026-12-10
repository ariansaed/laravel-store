<?php

namespace App\Livewire\Admin\Brands;

use AllowDynamicProperties;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[AllowDynamicProperties]
class BrandList extends Component
{
    use WithPagination, WithFileUploads;

    #[validate('required')]
    public $name;

    #[Validate('nullable|image|mimes:jpeg,jpg,png|max:2048')]
    public $image;
    public $editIndex = null;
    public $search;

    public function createRow(): void
    {
        $this->validate();
        $imageName = $this->image?->hashName();
        try {
            DB::transaction(function () use ($imageName) {
                Brand::query()->create([
                    'name' => $this->name,
                    'slug' => make_slug($this->name),
                    'image' => $imageName,
                ]);
                if ($this->image) {
                    $this->image->storeAs('images/brands', $imageName, 'public');
                }
            });
        } catch (Throwable $e) {
            report($e);
            if ($imageName) {
                Storage::disk('public')->delete('images/brands/' . $imageName);
            }
            session()->flash('error', 'ایجاد برند با خطا مواجه شد.');
            return;
        }
        session()->flash('success', 'برند با موفقیت ایجاد شد!');
        $this->reset();
    }

    public function editRow(int $id): void
    {
        $brand = Brand::query()->findOrFail($id);
        $this->editIndex = $brand->id;
        $this->name = $brand->name;
        $this->reset('image');
    }

    public function updateRow(): void
    {
        $this->validate();
        $brand = Brand::query()->findOrFail($this->editIndex);
        $newImageName = $this->image?->hashName();
        $oldImageName = $brand->image;
        try {
            DB::transaction(function () use ($brand, $newImageName) {
                $brand->update([
                    'name' => $this->name,
                    'slug' => make_slug($this->name),
                    'image' => $newImageName ?? $brand->image,
                ]);
                if ($this->image) {
                    $this->image->storeAs('images/brands', $newImageName, 'public');
                }
            });
        } catch (Throwable $e) {
            report($e);
            if ($newImageName) {
                Storage::disk('public')->delete('images/brands/' . $newImageName);
            }
            session()->flash('error', 'ویرایش برند با خطا مواجه شد.');
            return;
        }
        if ($newImageName && $oldImageName) {
            Storage::disk('public')->delete('images/brands/' . $oldImageName);
        }
        session()->flash('success', 'برند با موفقیت ویرایش شد!');
        $this->reset(['name', 'image', 'editIndex']);
    }
    #[on('destroy-brand')]
    public function destroyRow(int $brand_id): void
    {
        Brand::destroy($brand_id);
    }

    #[computed]
    public function brands()
    {
        return Brand::query()->paginate(10);
    }

    public function placeholder(): View
    {
        return view('livewire.admin.lazy');
    }

    public function searchData(): void
    {
        $this->brands = Brand::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);
    }

    #[Layout('admin.master', ['title' => 'لیست برند ها'])]
    public function render(): view
    {
        $brands = Brand::query()->get();
        return view('livewire.admin.brands.brand-list', compact('brands'));
    }
}
