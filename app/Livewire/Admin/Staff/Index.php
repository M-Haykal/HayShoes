<?php

namespace App\Livewire\Admin\Staff;

use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public array $selectedRoles = [];

    public function saveRoles(int $userId): void
    {
        abort_unless(auth()->user()->hasPermission('manage_staff_roles'), 403);
        $this->validate(['selectedRoles' => ['array'], 'selectedRoles.*' => ['integer', 'exists:roles,id']]);

        $user = User::findOrFail($userId);
        abort_if($user->is(auth()->user()), 422, 'Role akun yang sedang digunakan tidak dapat diubah di sini.');
        $allowedRoleIds = Role::whereIn('name', ['admin', 'warehouse', 'production', 'customer_service', 'marketing'])->pluck('id');
        $roleIds = Role::whereIn('id', $this->selectedRoles)->whereIn('id', $allowedRoleIds)->pluck('id');
        $user->roles()->sync($roleIds);
        session()->flash('staff-saved', 'Role pengguna berhasil diperbarui.');
    }

    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_staff_roles'), 403);
        $staffRoles = ['admin', 'warehouse', 'production', 'customer_service', 'marketing'];
        return view('livewire.admin.staff.index', [
            'users' => User::with('roles')->where(fn ($query) => $query
                ->whereHas('roles', fn ($roles) => $roles->whereIn('name', $staffRoles))
                ->orWhereDoesntHave('roles'))
                ->when($this->search, fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$this->search.'%')->orWhere('email', 'like', '%'.$this->search.'%')))
                ->orderBy('name')->paginate(10),
            'roles' => Role::whereIn('name', $staffRoles)->orderBy('id')->get(),
        ]);
    }
}
