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

//    public function createRow(): void
//    {
//        $this->validate();
//        $image = null;
//        if ($this->image) {
//            try {
//                $image = $this->image->hashName();
//                $this->image->storeAs('images/brands', $image, 'public');
//            } catch (\Throwable $e) {
//                report($e);
//                session()->flash(
//                    'error', 'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.');
//                return;
//            }
//        }
//        try {
//            Brand::query()->create([
//                'name' => $this->name,
//                'slug' => make_slug($this->name),
//                'image' => $image,
//            ]);
//            session()->flash(
//                'success', 'دسته بندی ایجاد شد!',);
//            $this->reset();
//        } catch (\Throwable $e) {
//            if ($image && Storage::disk('public')->exists('images/brands/' . $image)) {
//                Storage::disk('public')->delete('images/brands/' . $image);
//            }
//            report($e);
//            session()->flash(
//                'error', 'مشکلی در ذخیره دسته‌بندی پیش اومد. لطفاً دوباره تلاش کنید.');
//        }
//    }
    public function createRow(): void
    {
        $this->validate();
        $imagePath = null;
        if ($this->image) {
            try {
                // ذخیره خودکار با نام هش شده در دیسک public
                $imagePath = $this->image->store('images/brands', 'public');
            } catch (\Throwable $e) {
                report($e);
                session()->flash('error', 'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.');
                return;
            }
        }
        try {
            DB::transaction(function () use ($imagePath) {
                Brand::query()->create([
                    'name' => $this->name,
                    'slug' => make_slug($this->name),
                    'image' => $imagePath, // یا basename($imagePath) اگر فقط نام فایل را می‌خواهید
                ]);
            });
            session()->flash('success', 'برند با موفقیت ایجاد شد!');
            $this->reset();
        } catch (\Throwable $e) {
            // حذف فایل در صورت بروز خطا در دیتابیس
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            report($e);
            session()->flash('error', 'مشکلی در ذخیره برند پیش آمد. لطفاً دوباره تلاش کنید.');
        }
    }

    public function editRow(int $id): void
    {
        $brand = Brand::query()->findOrFail($id);
        $this->editIndex = $brand->id;
        $this->name = $brand->name;
        $this->reset('image');
    }

//    public function updateRow(): void
//    {
//        $this->validate();
//        $brand = Brand::query()->findOrFail($this->editIndex);
//        // تصویر قبلی
//        $oldImage = $brand->image;
//        // فعلاً تصویر قبلی را نگه می‌داریم
//        $image = $oldImage;
//        // اگر تصویر جدید انتخاب شده
//        if ($this->image) {
//            try {
//                $image = $this->image->hashName();
//                $this->image->
//                storeAs('images/brands/', $image, 'public');
//            } catch (\Throwable $e) {
//                report($e);
//                session()->flash(
//                    'error', 'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.'
//                );
//                return;
//            }
//        }
//        try {
//
//            $brand->update([
//                'name' => $this->name,
//                'slug' => make_slug($this->name),
//                'image' => $image,
//            ]);
//            // اگر تصویر جدید آپلود شده،
//            // تصویر قبلی را حذف کن
//            if (
//                $this->image &&
//                $oldImage &&
//                Storage::disk('public')->exists('images/brands/' . $oldImage)
//            ) {
//                Storage::disk('public')->delete('images/brands/' . $oldImage);
//            }
//            session()->flash('success', ' برند ویرایش شد!');
//            $this->editIndex = null;
//            $this->reset();
//        } catch (\Throwable $e) {
//            // اگر تصویر جدید ذخیره شده ولی آپدیت دیتابیس شکست خورد،
//            // تصویر جدید را حذف می‌کنیم
//            if (
//                $this->image && $image !== $oldImage && Storage::disk('public')->exists('images/brands/' . $image)) {
//                Storage::disk('public')->delete('images/brands/' . $image);
//            }
//            report($e);
//            session()->flash(
//                'error',
//                'مشکلی در ویرایش برند پیش اومد. لطفاً دوباره تلاش کنید.'
//            );
//        }
//    }
    public function updateRow(): void
    {
        $this->validate();
        $brand = Brand::query()->findOrFail($this->editIndex);
        $oldImage = $brand->image;
        $newImagePath = null;
        // ۱. آپلود تصویر جدید در صورت وجود
        if ($this->image) {
            try {
                // حذف اسلش اضافه از انتهای مسیر
                $newImagePath = $this->image->store('images/brands', 'public');
            } catch (\Throwable $e) {
                report($e);
                session()->flash('error', 'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.');
                return;
            }
        }
        // ۲. به‌روزرسانی دیتابیس داخل تراکنش
        try {
            DB::transaction(function () use ($brand, $newImagePath) {
                $brand->update([
                    'name' => $this->name,
                    'slug' => make_slug($this->name),
                    // اگر تصویر جدید اپلود شده بود مسیر جدید، در غیر این صورت همان مسیر قبلی
                    'image' => $newImagePath ?? $brand->image,
                ]);
            });
            // ۳. در صورت موفقیت دیتابیس، تصویر قدیمی پاک می‌شود
            if ($newImagePath && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
            session()->flash('success', 'برند با موفقیت ویرایش شد!');
            // ریست کردن فرم و مقادیر ویرایش
            $this->reset(['name', 'image', 'editIndex']);
        } catch (\Throwable $e) {
            // ۴. در صورت شکست دیتابیس، تصویر جدیدِ آپلود شده پاک می‌شود
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }
            report($e);
            session()->flash('error', 'مشکلی در ویرایش برند پیش آمد. لطفاً دوباره تلاش کنید.');
        }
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
