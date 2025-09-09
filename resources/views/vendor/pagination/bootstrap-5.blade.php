@if ($paginator->hasPages())
    <div class="mt-3 text-center">
        {{-- Bagian Showing --}}
        <div>
            <p class="small text-muted mb-1">
                Menampilkan
                <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
                sampai
                <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
                dari
                <span class="fw-semibold">{{ $paginator->total() }}</span>
                data
            </p>
        </div>


        {{-- Pagination --}}
        <div style="margin-top: 20px">

            <nav>
                <ul class="pagination justify-content-center mb-0">
                    {{-- Tombol Sebelumnya --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">Sebelumnya</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}"
                                rel="prev">Sebelumnya</a></li>
                    @endif

                    {{-- Angka Halaman --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Tombol Selanjutnya --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}"
                                rel="next">Selanjutnya</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">Selanjutnya</span></li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@endif