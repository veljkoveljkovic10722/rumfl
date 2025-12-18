@if($pagesCount > 1)
<nav class="mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $currentPage - 1]) }}" tabindex="-1">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>
        @for($i = 1; $i <= $pagesCount; $i++)
            <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
            </li>
        @endfor
        <li class="page-item {{ $currentPage >= $pagesCount ? 'disabled' : '' }}">
            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $currentPage + 1]) }}">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
@endif
