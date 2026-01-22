@php

    $prefix = getUserRolePrefix(); // Will be 'admin', 'manager', etc...
    // dd($prefix);
    // dd(getUserRolePrefix(), Auth::user()->getRoleNames());

    $getWebsiteLogo = get_website_logo();
    $getWebsiteName = get_website_name();
    // dd($prefix);
@endphp

<header class="app-header fixed-top">
    <div class="app-header-inner">
        <div class="container-fluid py-2">
            <div class="app-header-content">
                <div class="row justify-content-between align-items-center">

                    <div class="col-auto">
                        <a id="sidepanel-toggler" class="sidepanel-toggler d-inline-block d-xl-none" href="#">
                            <i class="fa-solid fa-bars" style="font-size: 30px;" title="Menu"></i>
                        </a>

                    </div><!--//col-->
                    <div class="search-mobile-trigger d-sm-none col">
                        <i class="search-mobile-trigger-icon fa-solid fa-magnifying-glass"></i>
                    </div><!--//col-->


                    <div class="app-utilities col-auto">

                        <div class="app-utility-item app-user-dropdown dropdown">
                            <a class="dropdown-toggle" id="user-dropdown-toggle" data-bs-toggle="dropdown"
                                href="#" role="button" aria-expanded="false">
                               @if(Auth::user()->profile_pic === true)
                                <img src="" >
                               @else
                                <img src="{{ asset('assets/images/avatar.png') }}" >
                               @endif
                                <span>
                                    {{ Auth::user()->first_name??"" }} {{ Auth::user()->last_name??"" }}
                                </span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="user-dropdown-toggle">
                                <li>
                                    <a class="dropdown-item" href="account.html">
                                        <i class="fa-solid fa-user me-2"></i> Account
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="settings.html">
                                        <i class="fa-solid fa-gear me-2"></i> Settings
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form id="logoutDropdownForm" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logoutDropdownForm').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Log Out
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="app-sidepanel" class="app-sidepanel">
        <div id="sidepanel-drop" class="sidepanel-drop"></div>
        <div class="sidepanel-inner d-flex flex-column">
            <a href="#" id="sidepanel-close" class="sidepanel-close d-xl-none">&times;</a>
            <div class="app-branding">
                <a class="app-logo" href="{{ url($prefix. '/dashboard') }}"><img class="logo-icon me-2" src="{{ $getWebsiteLogo }}"
                        alt="logo"><span>{{ $getWebsiteName }}</span></a>

            </div>

            <nav id="app-nav-main" class="app-nav app-nav-main flex-grow-1">
                <ul class="app-menu list-unstyled accordion" id="menu-accordion">

                    @can('dashboard')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is($prefix.'/dashboard') ? 'active' : '' }}"
                            href="{{ url($prefix.'/dashboard') }}">
                                <span class="nav-icon">
                                    <i class="fa-solid fa-house"></i>
                                </span>
                                <span class="nav-link-text">Dashboard</span>
                            </a>
                        </li>
                    @endcan

                    @if(Auth::check() && Auth::user()->role_id == 1)

                        {{-- show role and permissions only admin. --}}
                        <li class="nav-item has-submenu">
                            @php
                                $isRoleActive =
                                    Request::is($prefix . '/manage_roles') ||
                                    Request::is($prefix . '/manage_permissions');
                            @endphp

                            <a class="nav-link submenu-toggle {{ $isRoleActive ? '' : 'collapsed' }}"
                                href="#sidebarInventory" data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $isRoleActive ? 'true' : 'false' }}" aria-controls="sidebarInventory">
                                <span class="nav-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </span>
                                <span class="nav-link-text">Roles & Permissions</span>
                                <span class="submenu-arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>

                            @php
                                $prefix = Request::segment(1);
                                $isRoleActive =
                                    Request::is($prefix . '/manage_roles*') ||
                                    Request::is($prefix . '/manage_permissions*') ||
                                    Request::is($prefix . '/assign_permissions*');
                            @endphp

                            <div class="collapse submenu submenu-1 {{ $isRoleActive ? 'show' : '' }}"
                                id="sidebarInventory">
                                <ul class="submenu-list list-unstyled">

                                    <!-- Role List -->
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_roles*') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_roles') }}">
                                            <i class="fa-solid fa-users-gear me-2"></i> Role List
                                        </a>
                                    </li>

                                    <!-- Permissions -->
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_permissions*') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_permissions') }}">
                                            <i class="fa-solid fa-key me-2"></i> Permissions
                                        </a>
                                    </li>

                                    <!-- Assign Permissions -->
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/assign_permissions*') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/assign_permissions') }}">
                                            <i class="fa-solid fa-user-check me-2"></i> Assign Permissions
                                        </a>
                                    </li>

                                </ul>
                            </div>

                        </li>

                        @include('partials.admin_header')

                    @endif

                    @if(Auth::check() && Auth::user()->role_id == 2)
                        @include('partials.product_manager_header')
                    @endif


                   @if(Auth::check() && Auth::user()->role_id == 7)
                        @include('partials.customer_support_header')
                   @endif

                    @php
                        $isSiteSettingsActive =
                            Request::is($prefix . '/manage_our_services') ||
                            Request::is($prefix . '/manage_about_us') ||
                            Request::is($prefix . '/manage_our_team') ||
                            Request::is($prefix . '/manage_blogs') ;
                    @endphp


                    @can('Pages Settings')
                        <li class="nav-item has-submenu">

                            <a class="nav-link submenu-toggle {{ $isSiteSettingsActive ? 'active' : '' }}" href="#"
                                data-bs-toggle="collapse" data-bs-target="#submenu-pages-settings"
                                aria-expanded="{{ $isSiteSettingsActive ? 'true' : 'false' }}"
                                aria-controls="submenu-pages-settings">
                                <span class="nav-icon">
                                    <i class="fa-solid fa-gear"></i>
                                </span>
                                <span class="nav-link-text">Pages settings</span>
                                <span class="submenu-arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>

                            <div id="submenu-pages-settings"
                                class="collapse submenu submenu-1 {{ $isSiteSettingsActive ? 'show' : '' }}"
                                data-bs-parent="#menu-accordion">
                                <ul class="submenu-list list-unstyled">

                                    @can('manage our services')
                                        <li class="submenu-item">
                                            <a class="submenu-link {{ Request::is($prefix . '/manage_our_services') ? 'active' : '' }}"
                                                href="{{ url($prefix . '/manage_our_services') }}">
                                                <i class="fa-solid fa-layer-group me-2"></i> Manage services
                                            </a>
                                        </li>
                                    @endcan

                                    @can('manage about us')
                                        <li class="submenu-item">
                                            <a class="submenu-link {{ Request::is($prefix . '/manage_about_us') ? 'active' : '' }}"
                                                href="{{ url($prefix . '/manage_about_us') }}">
                                                <i class="fa-solid fa-paint-roller me-2"></i> Manage about us
                                            </a>
                                        </li>
                                    @endcan

                                    @can('manage our team')
                                        <li class="submenu-item">
                                            <a class="submenu-link {{ Request::is($prefix . '/manage_our_team') ? 'active' : '' }}"
                                                href="{{ url($prefix . '/manage_our_team') }}">
                                                <i class="fa-solid fa-magnifying-glass-chart me-2"></i>Manage our team
                                            </a>
                                        </li>
                                    @endcan

                                    @can('manage blogs')
                                        <li class="submenu-item">
                                            <a class="submenu-link {{ Request::is($prefix . '/manage_blogs') ? 'active' : '' }}"
                                                href="{{ url($prefix . '/manage_blogs') }}">
                                                <i class="fa-solid fa-paint-roller me-2"></i> Manage blogs
                                            </a>
                                        </li>
                                    @endcan

                                    {{-- @can('manage seller help center') --}}
                                        <li class="submenu-item">
                                            <a class="submenu-link {{ Request::is($prefix . '/manage_seller_help_center') ? 'active' : '' }}"
                                                href="{{ url($prefix . '/manage_seller_help_center') }}">
                                                <i class="fa-solid fa-paint-roller me-2"></i> Manage seller help center
                                            </a>
                                        </li>
                                    {{-- @endcan --}}

                                </ul>
                            </div>
                        </li>
                    @endcan


                    @php
                        $isHelpCenterActive =
                            Request::is($prefix . '/manage_seller_help_center') ||
                            Request::is($prefix . '/manage_user_help_center') ;
                            // Request::is($prefix . '/manage_user_support_center') ||
                            // Request::is($prefix . '/manage_blogs') ;
                    @endphp


                    @can('manage help center')

                        <li class="nav-item has-submenu">

                            <a class="nav-link submenu-toggle {{ $isHelpCenterActive ? 'active' : '' }}" href="#"
                                data-bs-toggle="collapse" data-bs-target="#submenu-help-center"
                                aria-expanded="{{ $isHelpCenterActive ? 'true' : 'false' }}"
                                aria-controls="submenu-help-center">
                                <span class="nav-icon">
                                    <i class="fa-solid fa-gear"></i>
                                </span>
                                <span class="nav-link-text">Manage help center</span>
                                <span class="submenu-arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>

                            <div id="submenu-help-center"
                                class="collapse submenu submenu-1 {{ $isHelpCenterActive ? 'show' : '' }}"
                                data-bs-parent="#menu-accordion">
                                <ul class="submenu-list list-unstyled">
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_seller_help_center') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_seller_help_center') }}">
                                           <i class="fa-solid fa-circle-question"></i> Manage seller help center
                                        </a>
                                    </li>
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_user_help_center') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_user_help_center') }}">
                                           <i class="fa-solid fa-circle-question"></i> Manage user help center
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                    @endcan

                    @php
                        $isSupportCenterActive =
                            Request::is($prefix . '/manage_seller_support_center') ||
                            Request::is($prefix . '/manage_user_support_center');
                            // Request::is($prefix . '/manage_our_team') ||
                            // Request::is($prefix . '/manage_blogs') ;
                    @endphp

                    @can('manage support center')

                        <li class="nav-item has-submenu">

                            <a class="nav-link submenu-toggle {{ $isSupportCenterActive ? 'active' : '' }}" href="#"
                                data-bs-toggle="collapse" data-bs-target="#submenu-support-center"
                                aria-expanded="{{ $isSupportCenterActive ? 'true' : 'false' }}"
                                aria-controls="submenu-support-center">
                                <span class="nav-icon">
                                    <i class="fa-solid fa-gear"></i>
                                </span>
                                <span class="nav-link-text">Manage support center</span>
                                <span class="submenu-arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>

                            <div id="submenu-support-center"
                                class="collapse submenu submenu-1 {{ $isSupportCenterActive ? 'show' : '' }}"
                                data-bs-parent="#menu-accordion">
                                <ul class="submenu-list list-unstyled">
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_seller_support_center') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_seller_support_center') }}">
                                           <i class="fa-solid fa-circle-question"></i> Manage seller support center
                                        </a>
                                    </li>
                                    <li class="submenu-item">
                                        <a class="submenu-link {{ Request::is($prefix . '/manage_user_support_center') ? 'active' : '' }}"
                                            href="{{ url($prefix . '/manage_user_support_center') }}">
                                           <i class="fa-solid fa-circle-question"></i> Manage user support center
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                    @endcan

                </ul>
            </nav>

            <div class="app-sidepanel-footer">
                <nav class="app-nav app-nav-footer">
                    <ul class="app-menu footer-menu list-unstyled">
                        <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                            @csrf
                            <li class="nav-item">
                                <button type="submit" class="nav-link btn btn-link text-start w-100">
                                    <span class="nav-icon">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                    </span>
                                    <span class="nav-text">Logout</span>
                                </button>
                            </li>
                        </form>
                    </ul>
                </nav>
            </div>

        </div>
    </div>
</header>
