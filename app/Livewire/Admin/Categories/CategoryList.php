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
use Throwable;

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

        $imageName = $this->image->hashName();
        $imagePath = 'images/categories/' . $imageName;
        try {
            DB::transaction(function () use ($imageName) {
                Category::query()->create([
                    'name'      => $this->name,
                    'slug'      => make_unique_slug($this->name, Category::class),
                    'image'     => $imageName,
                    'parent_id' => $this->parent_id,
                ]);
                $stored = $this->image->storeAs('images/categories', $imageName, 'public');
                if (! $stored) {
                    throw new \RuntimeException('ذخیره‌سازی تصویر دسته‌بندی با شکست مواجه شد');
                }
            });
        } catch (\Throwable $e) {
            report($e);
            Storage::disk('public')->delete($imagePath);
            session()->flash('error', 'ایجاد دسته‌بندی با خطا مواجه شد.');
            return;
        }
        session()->flash('success', 'دسته‌بندی ایجاد شد!');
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
        $newImageName = $this->image?->hashName();
        $oldImageName = $category->image;
        try {
            DB::transaction(function () use ($category, $newImageName) {
                $category->update([
                    'name'      => $this->name,
                    'slug'      => make_unique_slug($this->name, Category::class),
                    'image'     => $newImageName ?? $category->image,
                    'parent_id' => $this->parent_id,
                ]);
                if ($this->image) {
                    $stored = $this->image->storeAs('images/categories', $newImageName, 'public');
                    if (! $stored) {
                        throw new \RuntimeException('ذخیره‌سازی تصویر دسته‌بندی با شکست مواجه شد');
                    }
                }
            });
        } catch (Throwable $e) {
            report($e);
            if ($newImageName) {
                Storage::disk('public')->delete('images/categories/' . $newImageName);
            }
            session()->flash('error', 'ویرایش دسته‌بندی با خطا مواجه شد.');
            return;
        }
        // عکس قدیمی فقط بعد از موفقیت کامل پاک می‌شه
        if ($newImageName && $oldImageName) {
            Storage::disk('public')->delete('images/categories/' . $oldImageName);
        }
        $this->reset();
        session()->flash('success', 'دسته‌بندی ویرایش شد!');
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
