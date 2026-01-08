<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Attributes\Title;
use Livewire\Component;

class BookList extends Component
{
    //public $count = 0;
    //public function increment()
    //{
    //    $this->count++;
    //}
    public $term = '';

    public function deleteBook(Book $book)
    {
        $book->delete();
    }

    #[Title('Book List - Home')]
    public function render()
    {
        if ($this->term) {
            return view('livewire.book-list', [
                'books' => Book::where('title', 'like', "%{$this->term}%")->get(),
            ]);
        }
        return view('livewire.book-list', [
            'books' => Book::all()
        ]);
    }
}
