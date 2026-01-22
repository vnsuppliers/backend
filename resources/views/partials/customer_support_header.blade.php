@can('manage_vendor_support')
    <li class="nav-item">
        <a class="nav-link {{ Request::is($prefix . '/manage_vendor_support') ? 'active' : '' }}"
            href="{{ url($prefix . '/manage_vendor_support') }}">
            <span class="nav-icon">
                <i class="fa-solid fa-circle-question"></i>
            </span>
            <span class="nav-link-text">vendor Customer support</span>
        </a>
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

        <a class="nav-link submenu-toggle {{ $isVendorActive ? '' : 'collapsed' }}" href="#sidebarOrders"
            data-bs-toggle="collapse" role="button" aria-expanded="{{ $isVendorActive ? 'true' : 'false' }}"
            aria-controls="sidebarOrders">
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
