<header class="flex justify-between">
    <div>
        <h3>Hi, {{ $name }}</h3>
        <p>{{ $subtitle }}</p>
    </div>
    {{-- <form>
            <span class="mr-2">Your Name: </span>
            <input type="text" wire:model="name">
            <button wire:click.prevent="$refresh">Update</button>
        </form> --}}
    <form wire:submit="$refresh">
        <span class="mr-2">Your Name: </span>
        <input type="text" wire:model.live.debounce.500ms="name">
        <button>Update</button>
    </form>
</header>
