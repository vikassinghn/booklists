<div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                @foreach ($columns as $column)
                    <th
                        class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wide {{ $column['class'] ?? '' }}">
                        {{ $column['label'] }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100 bg-white">
            @forelse ($this->rows as $row)
                <tr class="hover:bg-gray-50 transition border-t">
                    @foreach ($columns as $column)
                        <td class="px-4 py-3 text-gray-900">
                            @switch($column['type'])
                                @case('field')
                                    {{ data_get($row, $column['field']) }}
                                @break

                                @case('actions')
                                    <div class="flex justify-center gap-3">
                                        @forelse ($column['actions'] as $action)
                                            <button>
                                                {{ $action['label'] }}
                                            </button>
                                        @empty
                                        @endforelse
                                    </div>
                                @break

                                @default
                            @endswitch
                        </td>
                    @endforeach
                </tr>
                @empty
                @endforelse
            </tbody>
        </table>
        @if ($this->rows->hasPages())
            <div class="p-4 border-t bg-gray-50">
                {{ $this->rows->links() }}
        @endif
    </div>
