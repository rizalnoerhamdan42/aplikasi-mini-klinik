@php

  if (isset($patient)) {
    //edit
    $nama_submenu = "Edit Pasien";
    $slug = "patient.edit";
  } else {
    // tambah
    $nama_submenu = "Tambah Pasien";
    $slug = "patient.create";
  }
  $currentRouteName = Route::currentRouteName();


  $menuItems = [
    // [
    //   'name' => 'Dashboard',
    //   'icon' => 'bx bx-home-circle',
    //   'url' => '/',
    //   'slug' => 'dashboard',
    // ],
    [
      'menuHeader' => 'Master Data'
    ],
    [
      'name' => 'Data Pasien',
      'icon' => 'menu-icon tf-icons ri-home-smile-line',
      'url' => 'javascript:void(0);',
      'slug' => 'pasien',
      'submenu' => [
        [
          'name' => 'Daftar Pasien',
          'url' => '/',
          'slug' => 'patient.list-patient',
        ],
        [
          'name' => 'Tambah Pasien',
          'url' => '/patient/form',
          'slug' => 'patient.create',
        ],
      ]
    ],
    [
      'menuHeader' => 'Kunjungan'
    ],



    [
      'name' => 'Rawat Jalan',
      'icon' => 'ri-health-book-line',
      'url' => 'javascript:void(0);',
      'slug' => 'visit',
      'submenu' => [
        [
          'name' => 'Kunjungan Rawat Jalan',
          'url' => 'visit/kunjungan',
          'slug' => 'visit.index',
        ],
        [
          'name' => 'Daftar Rawat Jalan',
          'url' => '/visit/create',
          'slug' => 'visit.create',
        ],

      ]
    ],


  ];

  $activeClass = null;


@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <div class="app-brand demo">
    <a href="{{ url('/') }}" class="app-brand-link">
      <span class="app-brand-logo demo me-1">
        @include('_partials.macros', ["height" => 20])
      </span>
      <span class="app-brand-text demo menu-text fw-semibold ms-2">e-Klinik</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="menu-toggle-icon d-xl-block align-middle"></i>
    </a>
  </div>


  <div class="menu-inner-shadow"></div>

  <li class="menu-item active">
    <a href="{{ url('/') }}" class="menu-link">
      <i class="menu-icon bx bx-home-circle"></i>
      <div>Dashboard</div>
    </a>
  </li>


  <ul class="menu-inner py-1">
    @foreach ($menuItems as $menu)
      @if (isset($menu['menuHeader']))
        <li class="menu-header mt-7">
          <span class="menu-header-text">{{ $menu['menuHeader'] }}</span>
        </li>
      @else
        @php
          $activeClass = '';
          if ($currentRouteName === $menu['slug']) {
            $activeClass = 'active';
          } elseif (isset($menu['submenu'])) {
            foreach ($menu['submenu'] as $submenu) {
              if ($currentRouteName === $submenu['slug']) {
                $activeClass = 'active open';
              }
            }
          }
        @endphp
        <li class="menu-item {{ $activeClass }}">
          <a href="{{ url($menu['url']) }}" class="{{ isset($menu['submenu']) ? 'menu-link menu-toggle' : 'menu-link' }}">
            <i class="{{ $menu['icon'] }}"></i>
            <div>{{ $menu['name'] }}</div>
          </a>

          @if (isset($menu['submenu']))
            @include('layouts.sections.menu.submenu', ['submenu' => $menu['submenu']])

          @endif

        </li>
      @endif
    @endforeach
  </ul>


</aside>