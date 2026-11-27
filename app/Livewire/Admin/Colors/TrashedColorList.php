<?php

namespace App\Livewire\Admin\Colors;

use App\Models\Color;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class TrashedColorList extends Component
{
    use WithPagination;

    #[computed()]
    public function colors(): paginator
    {
        return Color::query()
            ->onlyTrashed()->paginate(10);
    }

    #[on('hard-destroy-color')]
    public function hardDestroyRow(int $color_id): void
    {
        Color::query()->withTrashed()->findOrFail($color_id)->forceDelete();

    }

    public function placeholder(): View
    {
        return view('livewire.admin.lazy');
    }

    public function restoreRow(int $color_id): void
    {
        Color::withTrashed()->findOrFail($color_id)->restore();
    }

    #[Layout('admin.master'), Title('لیست رنگ های حذف شده')]
    public function render(): view
    {
        return view('livewire.admin.colors.trashed-color-list');
    }
}
