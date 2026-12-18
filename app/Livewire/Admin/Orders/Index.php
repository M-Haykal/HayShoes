<?php

namespace App\Livewire\Admin\Orders;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_customer_orders'), 403);

        return view('livewire.admin.orders.index', [
            'orders' => DB::table('orders')->leftJoin('users', 'users.id', '=', 'orders.user_id')
                ->select('orders.*', 'users.name as customer_name', 'users.email as customer_email')
                ->orderByDesc('orders.created_at')->get(),
        ]);
    }
}
