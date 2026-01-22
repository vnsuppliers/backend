@can('Manage Categories')
    <li class="nav-item has-submenu">
        @php
            $isCategoryActive = Request::is($prefix . '/category_list');
        @endphp

        <a class="nav-link submenu-toggle {{ $isCategoryActive ? '' : 'collapsed' }}"
            href="#sidebarCategory" data-bs-toggle="collapse" role="button"
            aria-expanded="{{ $isCategoryActive ? 'true' : 'false' }}" aria-controls="sidebarCategory">
            <span class="nav-icon">
                <i class="fa-solid fa-layer-group"></i>
            </span>
            <span class="nav-link-text">Manage Categories</span>
            <span class="submenu-arrow">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </a>
        <div class="collapse submenu submenu-1 {{ $isCategoryActive ? 'show' : '' }}"
            id="sidebarCategory">
            <ul class="submenu-list list-unstyled">
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/category_list') ? 'active' : '' }}"
                        href="{{ url($prefix . '/category_list') }}">
                        <i class="fa-solid fa-list me-2"></i> List
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan




@can('Manage products')
    <li class="nav-item has-submenu">
        @php
            $isProductSectionActive =
                Request::is($prefix . '/products_list') || Request::is($prefix . '/add-product');
        @endphp

        <a class="nav-link submenu-toggle {{ $isProductSectionActive ? '' : 'collapsed' }}"
            href="#" data-bs-toggle="collapse" data-bs-target="#submenu-manage-products"
            aria-expanded="{{ $isProductSectionActive ? 'true' : 'false' }}"
            aria-controls="submenu-manage-products">
            <span class="nav-icon">
                <i class="fa-solid fa-box"></i>
            </span>
            <span class="nav-link-text">Manage Products</span>
            <span class="submenu-arrow">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </a>

        <div id="submenu-manage-products"
            class="collapse submenu submenu-1 {{ $isProductSectionActive ? 'show' : '' }}"
            data-bs-parent="#menu-accordion">
            <ul class="submenu-list list-unstyled">
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/products_list') ? 'active' : '' }}"
                        href="{{ url($prefix . '/products_list') }}">
                        <i class="fa-solid fa-list me-2"></i> Product List
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan




@can('Manage Vendor Activity')
    <li class="nav-item has-submenu">
        @php
            $isVendorActive =
                Request::is($prefix . '/manage_vendor_registrations') ||
                Request::is($prefix . '/manage_vendor_product_activity') ||
                Request::is($prefix . '/vendor_sales_performance') ||
                Request::is($prefix . '/vendor_violation_logs') ||
                Request::is($prefix . '/vendor_product_approval');
        @endphp

        <a class="nav-link submenu-toggle {{ $isVendorActive ? '' : 'collapsed' }}"
            href="#sidebarOrders" data-bs-toggle="collapse" role="button"
            aria-expanded="{{ $isVendorActive ? 'true' : 'false' }}" aria-controls="sidebarOrders">
            <span class="nav-icon">
                <i class="fa-solid fa-chart-line"></i>
            </span>
            <span class="nav-link-text">Manage Vendor Activity</span>
            <span class="submenu-arrow">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </a>

        <div class="collapse submenu submenu-1 {{ $isVendorActive ? 'show' : '' }}" id="sidebarOrders">
            <ul class="submenu-list list-unstyled">
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_vendor_registrations') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_vendor_registrations') }}">
                        <i class="fa-solid fa-clipboard-list me-2"></i> Manage Vendor Registrations Logs
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_vendor_product_activity') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_vendor_product_activity') }}">
                        <i class="fa-solid fa-boxes-stacked me-2"></i> Vendor Products Activity Logs
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/vendor_sales_performance') ? 'active' : '' }}"
                        href="{{ url($prefix . '/vendor_sales_performance') }}">
                        <i class="fa-solid fa-chart-column me-2"></i> Vendor Sales Performance
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/vendor_violation_logs') ? 'active' : '' }}"
                        href="{{ url($prefix . '/vendor_violation_logs') }}">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Vendor Violation Logs
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/vendor_product_approval') ? 'active' : '' }}"
                        href="{{ url($prefix . '/vendor_product_approval') }}">
                        <i class="fa-solid fa-check-circle me-2"></i> Product Approvals
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan



@can('Product policies')
    <li class="nav-item">
        <a class="nav-link {{ Request::is($prefix . '/product_policies') ? 'active' : '' }}"
            href="{{ url($prefix . '/product_policies') }}">
            <span class="nav-icon">
                <i class="fa-solid fa-scroll me-2"></i>
            </span>
            <span class="nav-link-text">Product Policies</span>
        </a>
    </li>
@endcan



@can('Manage Orders')
    <li class="nav-item has-submenu">
        @php
            $isOrdersActive =
                Request::is($prefix . '/manage_users_orders') ||
                Request::is($prefix . '/manage_vendor_orders');
        @endphp

        <a class="nav-link submenu-toggle {{ $isOrdersActive ? '' : 'collapsed' }}"
            href="#sidebarPurchases" data-bs-toggle="collapse" role="button"
            aria-expanded="{{ $isOrdersActive ? 'true' : 'false' }}"
            aria-controls="sidebarPurchases">
            <span class="nav-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </span>
            <span class="nav-link-text">Manage Orders</span>
            <span class="submenu-arrow">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </a>

        <div class="collapse submenu submenu-1 {{ $isOrdersActive ? 'show' : '' }}"
            id="sidebarPurchases">
            <ul class="submenu-list list-unstyled">
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_users_orders') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_users_orders') }}">
                        <i class="fa-solid fa-user-tag me-2"></i> Users Orders
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_vendor_orders') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_vendor_orders') }}">
                        <i class="fa-solid fa-store me-2"></i> Vendor Orders
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link" href="{{ url(Request::segment(1) . '/purchase-returns') }}">
                        <i class="fa-solid fa-rotate-left me-2"></i> Return
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan




@can('Payments & Commissions')
    <li class="nav-item">
        <a class="nav-link {{ Request::is($prefix . '/payments') ? 'active' : '' }}"
            href="{{ url($prefix . '/payments') }}">
            <span class="nav-icon">
                <i class="fa-solid fa-money-bill-wave"></i>
            </span>
            <span class="nav-link-text">Payments & Commissions</span>
        </a>
    </li>
@endcan


@php
    $isSiteSettingsActive =
        Request::is($prefix . '/manage_sections') ||
        Request::is($prefix . '/webiste_apperance') ||
        Request::is($prefix . '/manage_seo_meta_data');
@endphp



@can('Site Settings')
    <li class="nav-item has-submenu">
        <a class="nav-link submenu-toggle {{ $isSiteSettingsActive ? 'active' : '' }}" href="#"
            data-bs-toggle="collapse" data-bs-target="#submenu-site-settings"
            aria-expanded="{{ $isSiteSettingsActive ? 'true' : 'false' }}"
            aria-controls="submenu-site-settings">
            <span class="nav-icon">
                <i class="fa-solid fa-gear"></i>
            </span>
            <span class="nav-link-text">Site Settings</span>
            <span class="submenu-arrow">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </a>

        <div id="submenu-site-settings"
            class="collapse submenu submenu-1 {{ $isSiteSettingsActive ? 'show' : '' }}"
            data-bs-parent="#menu-accordion">
            <ul class="submenu-list list-unstyled">
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_sections') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_sections') }}">
                        <i class="fa-solid fa-layer-group me-2"></i> Sections
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/webiste_apperance') ? 'active' : '' }}"
                        href="{{ url($prefix . '/webiste_apperance') }}">
                        <i class="fa-solid fa-paint-roller me-2"></i> Website Appearance
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_seo_meta_data') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_seo_meta_data') }}">
                        <i class="fa-solid fa-magnifying-glass-chart me-2"></i> SEO Meta Data
                    </a>
                </li>
                <li class="submenu-item">
                    <a class="submenu-link {{ Request::is($prefix . '/manage_sliders') ? 'active' : '' }}"
                        href="{{ url($prefix . '/manage_sliders') }}">
                        <i class="fa-solid fa-paint-roller me-2"></i> Manage slider
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan





