<?php

namespace App\Livewire\Common;

use Livewire\Component;
use Livewire\WithPagination;

class CustomTable extends Component
{
    use WithPagination;
    public array $columns = [];
    public $modelClass;
    public int $perPage = 10;

    public function mount(array $columns, $modelClass, $perPage = 10)
    {
        $this->columns = $columns;
        $this->modelClass = $modelClass;
        $this->perPage = $perPage;
    }

    public function getRowsProperty()
    {
        return $this->modelClass::paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.common.custom-table');
    }
}
