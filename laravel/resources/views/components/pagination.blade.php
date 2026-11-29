@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <button type="button" class="secondary" wire:click="previousPage" @disabled($paginator->onFirstPage())>Previous</button>
        <button type="button" class="secondary" wire:click="nextPage" @disabled(! $paginator->hasMorePages())>Next</button>
    </nav>
@endif
