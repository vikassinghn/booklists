<div>
    <livewire:page-header subtitle="Here's a list of your books..." />


    {{-- Search Bar --}}
    <input type="text" wire:model.live.debounce.500ms="term" placeholder="Search for Books..." class="search">

    {{-- <div>
        <p>Count: {{ $count }}</p>
        <button wire:click="increment">+1</button>
    </div> --}}
    <ul class="list">
        @foreach ($books as $book)
            <li wire:key={{ $book->id }}>
                <button wire:click="deleteBook({{ $book->id }})">Delete</button>
                <h3>{{ $book->title }}</h3>
                <h4>{{ $book->author }}</h4>
                <p>Rating: {{ $book->rating }}/10</p>
            </li>
        @endforeach
    </ul>
</div>
