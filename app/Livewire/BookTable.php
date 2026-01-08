<?php

namespace App\Livewire;

use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class BookTable extends Component
{
    public $tableColumns = [
        ['label' => 'ID', 'type' => 'field', 'field' => 'id'],
        ['label' => 'Title', 'type' => 'field', 'field' => 'title'],
        ['label' => 'Author', 'type' => 'field', 'field' => 'author'],
        ['label' => 'Rating', 'type' => 'field', 'field' => 'rating'],
        [
            'label' => 'Actions',
            'type' => 'actions',
            'class' => 'text-center w-40',
            'actions' => [
                ['label' => 'View', 'icon' => 'eye', 'color' => 'sky'],
                ['label' => 'Edit', 'icon' => 'pencil', 'color' => 'blue'],
                ['label' => 'Delete', 'icon' => 'trash', 'color' => 'red'],
            ],
        ]
    ];

    public $modelClass = Book::class;
    public int $perPage = 10;

    public function render()
    {
        return view('livewire.book-table');
    }
}
