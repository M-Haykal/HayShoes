<?php

namespace App\Livewire\Admin\Production;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_production'), 403);

        return view('livewire.admin.production.index', [
            'orders' => DB::table('orders')->whereIn('status', ['pending', 'processing'])->orderBy('created_at')->get(),
        ]);
    }
}
