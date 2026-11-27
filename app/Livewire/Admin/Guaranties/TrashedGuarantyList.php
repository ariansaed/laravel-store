<?php

namespace App\Livewire\Admin\Guaranties;

use App\Models\Guaranty;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class TrashedGuarantyList extends Component
{
    use WithPagination;

    #[computed()]
    public function guaranties(): paginator
    {
        return Guaranty::query()
            ->onlyTrashed()->paginate(10);
    }

    #[on('hard-destroy-guaranty')]
    public function hardDestroyRow(int $guaranty_id): void
    {
        Guaranty::query()->withTrashed()->findOrFail($guaranty_id)->forceDelete();

    }

    public function placeholder(): View
    {
        return view('livewire.admin.lazy');
    }

    public function restoreRow(int $guaranty_id): void
    {
        Guaranty::withTrashed()->findOrFail($guaranty_id)->restore();
    }

    #[Layout('admin.master'), Title('لیست گارانتی های حذف شده')]
    public function render(): View
    {
        return view('livewire.admin.guaranties.trashedguaranty-list');
    }
}
