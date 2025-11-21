<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
    <img src="{{ asset('displayFileBe/' . config('logo_page_login')) }}" alt="img-profile" class="rounded-circle">
    <span class="d-none d-md-block ps-2" style="color: white">{{ \decrypted::decrypted(Auth::user()->name) }}</span>
</a>
<span style="margin-left: 10px;color: white;border-left: 1px solid white;padding-left: 10px;">
    <form method="post" action="{{ route('logout') }}" >
        @csrf
        <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
            onclick="event.preventDefault(); this.closest('form').submit();" aria-expanded="false">
            <i class="bi bi-box-arrow-left"></i>&nbsp;
            <span>Logout</span>
        </a>
    </form>
</span>
