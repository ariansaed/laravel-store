<?php

namespace App\Livewire\Admin\Categories;


use AllowDynamicProperties;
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
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[AllowDynamicProperties]
class CategoryList extends Component
{
    use WithPagination, WithFileUploads;

    #[validate('required')]
    public string $name = '';

    public ?int $parent_id = null;

    #[Validate('nullable|image|mimes:jpeg,jpg,png|max:2048')]
    public ?TemporaryUploadedFile $image = null;

    public ?int $editIndex = null;
    public string $search = '';

    public function createRow(): void
    {
        $this->validate();
        try {
            $image = $this->image->hashName();
            $this->image->storeAs('images/categories', $image, 'public');
        } catch (\Throwable $e) {
            report($e);
            session()->flash(
                'error',
                'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.'
            );
            return;
        }
        $imageName = $this->image->hashName();
        $imagePath = 'images/categories/' . $imageName;
        try {
            DB::transaction(function () use ($imageName) {
                Category::query()->create([
                    'name' => $this->name,
                    'slug' => make_slug($this->name),
                    'image' => $imageName,
                    'parent_id' => $this->parent_id,
                ]);
                $this->image->storeAs('images/categories', $imageName, 'public');
            });
            session()->flash('success', 'دسته بندی ایجاد شد!');
            $this->reset();
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($imagePath);
            report($e);
            session()->flash('error', 'مشکلی در ذخیره دسته‌بندی پیش اومد. لطفاً دوباره تلاش کنید.');
        }
    }

    public function editRow(int $id): void
    {
        $category = Category::query()->findOrFail($id);
        $this->editIndex = $category->id;
        $this->name = $category->name;
        $this->parent_id = $category->parent_id;
        $this->reset('image');
    }

    public function updateRow(): void
    {
        $this->validate();
        $category = Category::query()->findOrFail($this->editIndex);
        // تصویر قبلی
        $oldImage = $category->image;
        // فعلاً تصویر قبلی را نگه می‌داریم
        $image = $oldImage;
        // اگر تصویر جدید انتخاب شده
        if ($this->image) {
            try {
                $image = $this->image->hashName();
                $this->image->storeAs('images/categories/', $image, 'public');
            } catch (\Throwable $e) {
                report($e);
                session()->flash(
                    'error',
                    'آپلود تصویر با مشکل مواجه شد. لطفاً دوباره تلاش کنید.'
                );
                return;
            }
        }
        try {

            $category->update([
                'name' => $this->name,
                'slug' => make_slug($this->name),
                'image' => $image,
                'parent_id' => $this->parent_id,
            ]);
            // اگر تصویر جدید آپلود شده،
            // تصویر قبلی را حذف کن
            if (
                $this->image &&
                $oldImage &&
                Storage::disk('public')->exists('images/categories/' . $oldImage)
            ) {
                Storage::disk('public')->delete('images/categories/' . $oldImage);
            }
            session()->flash('success', 'دسته بندی ویرایش شد!');
            $this->editIndex = null;
            $this->reset();
        } catch (\Throwable $e) {
            // اگر تصویر جدید ذخیره شده ولی آپدیت دیتابیس شکست خورد،
            // تصویر جدید را حذف می‌کنیم
            if (
                $this->image && $image !== $oldImage && Storage::disk('public')->exists('images/categories/' . $image)
            ) {
                Storage::disk('public')->delete('images/categories/' . $image);
            }
            report($e);
            session()->flash(
                'error',
                'مشکلی در ویرایش دسته‌بندی پیش اومد. لطفاً دوباره تلاش کنید.'
            );
        }
    }

    #[On('destroy-category')]
    public function destroyRow(int $category_id): void
    {
        Category::destroy($category_id);
    }

    #[Computed]
    public function categories(): LengthAwarePaginator
    {
        return Category::query()->with('parentCategory')->paginate(10);
    }

    public function placeholder(): View
    {
        return view('livewire.admin.lazy');
    }

    public function searchData(): void
    {
        $this->categories = Category::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->with('parentCategory')->paginate(10);
    }

    #[Layout('admin.master', ['title' => 'لیست دسته بندی ها'])]
    public function render(): view
    {
        $categories = Category::getCategories();
        return view('livewire.admin.categories.category-list', compact('categories'));
    }
}
