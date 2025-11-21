<th scope="col" class="px-3 py-2" wire:click="setSortBy('{{ $name }}')">
    {{ $displayName }}
    @if ($sortBy !== $name)
        <span style="font-size: 14px"><i class="bi bi-arrow-down-up"></i></span>
    @elseif($sortDir === 'ASC')
        <span style="font-size: 20px"><i class="bi bi-sort-alpha-down"></i></span>
    @else
        <span style="font-size: 20px"><i class="bi bi-sort-alpha-down-alt"></i></span>
    @endif
</th>
