@php
  $currentRoute = Route::currentRouteName();
@endphp

<ul class="menu-sub">
  @foreach ($submenu as $sub)
    <li class="menu-item {{ $currentRoute === $sub['slug'] ? 'active' : '' }}">
      <a href="{{ url($sub['url']) }}" class="menu-link">
        <div>{{ $sub['name'] }}</div>
      </a>
    </li>
  @endforeach
</ul>