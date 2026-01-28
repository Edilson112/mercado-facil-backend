@if ($paginator->hasPages())
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-end mb-0">
            @if($paginator->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="#">Anterior</a>
                </li>
            @else
                <li class="page-item">
                    <button class="page-link" wire:click="previousPage">Anterior</button>
                </li>
            @endif

            @foreach ($elements as $element)
                @if(is_array($element) || is_object($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <li class="page-item active">
                                <a class="page-link" href="#" wire:click="gotoPage({{$page}})"> {{$page}} <span
                                        class="sr-only">(current)</span></a>
                            </li>
                        @else
                            <li class="page-item"><a class="page-link" wire:click="gotoPage({{$page}})"
                                                     href="#"> {{$page}} </a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <li class="page-item">
                    <button class="page-link" wire:click="nextPage">Próxima</button>
                </li>
            @else
                <li class="page-item disabled">
                    <a class="page-link" href="#">Próxima</a>
                </li>
            @endif
        </ul>
    </nav>
@endif
