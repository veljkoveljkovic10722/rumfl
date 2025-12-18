<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">

        <span>Rumfl</span>
    </div>

    <ul class="admin-sidebar-menu">
        <li>
            <a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('products-admin.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>products</span>
            </a>
        </li>
        <li>
            <a href="{{ route('brands.index') }}" class="{{ request()->routeIs('admin.brands*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>brands</span>
            </a>
        </li>
        <li>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>categories</span>
            </a>
        </li>
        <li>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>users</span>
            </a>
        </li>
        <li>
            <a href="{{ route('specifications.index') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>specifications</span>
            </a>
        </li>
    </ul>
</aside>
