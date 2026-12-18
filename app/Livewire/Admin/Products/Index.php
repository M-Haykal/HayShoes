<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_products'), 403);

        return view('livewire.admin.products.index');
    }
}
