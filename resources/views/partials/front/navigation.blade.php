<ul class="navbar-nav main-nav">
  @foreach(config('public_navigation.header') as $group)
    @php
      $items = array_values(array_filter($group['items'], fn ($item) => $publishedPages[$item['key']] ?? false));
      $primary = $items[0] ?? null;
      $hasDropdown = count($items) > 1;
      $parentPublished = $publishedPages[$group['items'][0]['key']] ?? false;
    @endphp
    @if($primary)
      <li class="nav-item{{ $hasDropdown ? ' has-sub' : '' }} {{ request()->routeIs(...$group['active']) ? 'is-active' : '' }}">
        @if($hasDropdown && ! $parentPublished)
          <span class="nav-link">{{ $group['label'] }}</span>
        @else
          <a class="nav-link" href="{{ route($primary['route']) }}">{{ $primary['label'] }}</a>
        @endif
        @if($hasDropdown)
          <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show {{ $group['label'] }} pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
          <ul class="dropdown-menu">
            @foreach($items as $item)
              <li><a class="dropdown-item" href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
            @endforeach
          </ul>
        @endif
      </li>
    @endif
  @endforeach
</ul>
