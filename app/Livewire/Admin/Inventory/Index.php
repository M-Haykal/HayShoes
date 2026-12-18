<?php

namespace App\Livewire\Admin\Inventory;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_inventory'), 403);

        return view('livewire.admin.inventory.index', [
            'sizes' => DB::table('shoe_sizes')->join('shoes', 'shoes.id', '=', 'shoe_sizes.shoe_id')
                ->select('shoe_sizes.*', 'shoes.name as shoe_name', 'shoes.sku')
                ->orderBy('shoes.name')->orderBy('shoe_sizes.size')->get(),
        ]);
    }
}
