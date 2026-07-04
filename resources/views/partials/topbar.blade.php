<div class="topbar">

    <h5 class="mb-0">
        @yield('title')
    </h5>

    <div>

        <i class="bi bi-person-circle fs-4"></i>

        <span class="ms-2 fw-semibold">
            {{ session('name') }}
        </span>

        <a href="/logout" class="btn btn-sm btn-outline-danger ms-3">
            Logout
        </a>

    </div>

</div>