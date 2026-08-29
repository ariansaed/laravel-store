<?php

namespace App\Livewire\Admin\Users;

use AllowDynamicProperties;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Nette\Utils\Paginator;

#[AllowDynamicProperties]
class UserList extends Component
{
    use WithPagination;

    #[validate('required')]
    public $name;
    #[validate('required|unique:users,email')]
    public $email;
    #[validate('nullable|unique:users,mobile')]
    public $mobile;
    #[validate('required|min:6')]
    public $password;
    #[Validate('max:255')]
    public $search;
    public $editIndex = null;

    public function createRow(): void
    {
        $this->validate();
        User::query()->create([
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'password' => Hash::make($this->password)
        ]);
        session()->flash('success', 'کاربر ایجاد شد !');
        $this->reset(['name', 'email', 'mobile', 'password']);
    }

    public function editRow($id): void
    {
        $this->editIndex = $id;
        $user = User::query()->findOrFail($id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->mobile = $user->mobile;
    }

    public function updateRow(): void
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,' . $this->editIndex,
            'mobile' => 'required|min:11|max:11|unique:users,mobile,' . $this->editIndex,
        ]);
        $user = User::query()->findOrFail($this->editIndex);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'password' => $this->password ? Hash::make($this->password) : $user->password
        ]);
        session()->flash('success', 'کاربر  ویرایش شد !');
        $this->editIndex = null;
        $this->reset();
    }

    public function searchData(): void
    {
        $this->users = User::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('mobile', 'like', '%' . $this->search . '%');
            })
            ->paginate(5);
    }

    #[computed]
    public function users()
    {
        return User::query()->paginate(5);
    }

    public function placeholder(): view
    {
        return view('livewire.admin.lazy');
    }

    #[Layout('admin.master', ['title' => 'لیست کاربران'])]
    public function render(): View
    {
        $users = User::query()->get();
        return view('livewire.admin.users.user-list', compact('users'));
    }
}
