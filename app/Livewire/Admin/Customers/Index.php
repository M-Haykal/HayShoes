<?php

namespace App\Livewire\Admin\Customers;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        abort_unless(auth()->user()->hasPermission('view_all_customers'), 403);

        return view('livewire.admin.customers.index', [
            'customers' => User::whereDoesntHave('roles', fn ($query) => $query->whereIn('name', ['admin', 'warehouse', 'production', 'customer_service', 'marketing']))
                ->latest()->get(),
        ]);
    }
}
