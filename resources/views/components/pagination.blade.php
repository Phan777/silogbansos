@if($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;
            padding:12px 16px;border-top:1px solid #e8ecf0;background:#fff;
            flex-wrap:wrap;gap:8px">

    <div style="font-size:12px;color:#888">
        Menampilkan
        <strong>{{ $paginator->firstItem() }}</strong>
        –
        <strong>{{ $paginator->lastItem() }}</strong>
        dari
        <strong>{{ $paginator->total() }}</strong>
        data
    </div>

    <div style="display:flex;align-items:center;gap:4px;flex-wrap:wrap">

        {{-- Tombol Pertama --}}
        @if($paginator->onFirstPage())
            <span style="padding:5px 10px;border-radius:6px;
                         border:1px solid #e8ecf0;background:#f5f5f5;
                         color:#aaa;font-size:12px;cursor:not-allowed">
                <i class="ti ti-chevrons-left"></i>
            </span>
        @else
            <a href="{{ $paginator->url(1) }}"
               style="padding:5px 10px;border-radius:6px;
                      border:1px solid #e8ecf0;background:#fff;
                      color:#1a2942;text-decoration:none;font-size:12px;
                      transition:all .15s"
               onmouseover="this.style.background='#e3f2fd'"
               onmouseout="this.style.background='#fff'">
                <i class="ti ti-chevrons-left"></i>
            </a>
        @endif

        {{-- Tombol Sebelumnya --}}
        @if($paginator->onFirstPage())
            <span style="padding:5px 12px;border-radius:6px;
                         border:1px solid #e8ecf0;background:#f5f5f5;
                         color:#aaa;font-size:12px;cursor:not-allowed">
                <i class="ti ti-chevron-left"></i> Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="padding:5px 12px;border-radius:6px;
                      border:1px solid #e8ecf0;background:#fff;
                      color:#1a2942;text-decoration:none;font-size:12px;
                      transition:all .15s"
               onmouseover="this.style.background='#e3f2fd'"
               onmouseout="this.style.background='#fff'">
                <i class="ti ti-chevron-left"></i> Sebelumnya
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach($paginator->getUrlRange(
            max(1, $paginator->currentPage() - 2),
            min($paginator->lastPage(), $paginator->currentPage() + 2)
        ) as $page => $url)
            @if($page == $paginator->currentPage())
                <span style="padding:5px 12px;border-radius:6px;
                             background:#1a2942;color:#fff;
                             font-size:12px;font-weight:600">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}"
                   style="padding:5px 12px;border-radius:6px;
                          border:1px solid #e8ecf0;background:#fff;
                          color:#1a2942;text-decoration:none;font-size:12px;
                          transition:all .15s"
                   onmouseover="this.style.background='#e3f2fd'"
                   onmouseout="this.style.background='#fff'">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Tombol Selanjutnya --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="padding:5px 12px;border-radius:6px;
                      border:1px solid #e8ecf0;background:#fff;
                      color:#1a2942;text-decoration:none;font-size:12px;
                      transition:all .15s"
               onmouseover="this.style.background='#e3f2fd'"
               onmouseout="this.style.background='#fff'">
                Selanjutnya <i class="ti ti-chevron-right"></i>
            </a>
        @else
            <span style="padding:5px 12px;border-radius:6px;
                         border:1px solid #e8ecf0;background:#f5f5f5;
                         color:#aaa;font-size:12px;cursor:not-allowed">
                Selanjutnya <i class="ti ti-chevron-right"></i>
            </span>
        @endif

        {{-- Tombol Terakhir --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->url($paginator->lastPage()) }}"
               style="padding:5px 10px;border-radius:6px;
                      border:1px solid #e8ecf0;background:#fff;
                      color:#1a2942;text-decoration:none;font-size:12px;
                      transition:all .15s"
               onmouseover="this.style.background='#e3f2fd'"
               onmouseout="this.style.background='#fff'">
                <i class="ti ti-chevrons-right"></i>
            </a>
        @else
            <span style="padding:5px 10px;border-radius:6px;
                         border:1px solid #e8ecf0;background:#f5f5f5;
                         color:#aaa;font-size:12px;cursor:not-allowed">
                <i class="ti ti-chevrons-right"></i>
            </span>
        @endif

    </div>
</div>
@endif
