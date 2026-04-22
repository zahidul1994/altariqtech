<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 "
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="{{ url('/') }} " target="_blank">
            <img src="{{ Storage::url(Auth::user()->image ?: 'backend/assets/img/logo-ct-dark.png') }}"
                class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">{{ Auth::user()->user_type }}</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            @php
                $permissionServices = \App\Service\PermissionService::menuPermissionNames();
            @endphp
            @foreach ($permissionServices as $permissionService)
                @php
                    // Check if current user has permission for any child in this group
                    $hasAnyChildPermission = collect($permissionService['children'])->contains(function ($child) {
                        return auth()->user()->can($child['meta']);
                    });
                @endphp

                @if ($hasAnyChildPermission)
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#{{ $permissionService['meta'] }}" class="nav-link"
                        aria-controls="{{ $permissionService['meta'] }}" role="button" aria-expanded="false">
                        <div
                            class="icon icon-shape icon-sm text-center d-flex align-items-center justify-content-center">
                            <i
                                class="{{ @$permissionService['icon'] }} {{ @$permissionService['color'] }} text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ $permissionService['name'] }}</span>

                    </a>

                    <div class="collapse {{ Request::segment(2) && collect($permissionService['children'])->pluck('meta')->contains(Request::segment(2)) ? 'show' : '' }}"
                        id="{{ $permissionService['meta'] }}">
                        <ul class="nav ms-4">
                            @foreach ($permissionService['children'] as $key => $motherChild)
                                @can($motherChild['meta'])
                                <li class="nav-item {{ Request::segment(2) == $motherChild['meta'] ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ url(Request::segment(1), $motherChild['meta']) }}">
                                        <i class="{{ @$motherChild['icon'] }} {{ @$motherChild['color'] }}"></i>
                                        <span
                                            class="sidenav-mini-icon">{{ strtoupper(substr($motherChild['name'], 0, 1)) }}</span>
                                        <span class="sidenav-normal">{{ $motherChild['name'] }} </span>
                                    </a>
                                </li>
                                @endcan
                            @endforeach
                        </ul>
                    </div>

                </li>
                @endif
            @endforeach

        </ul>
    </div>

</aside>
