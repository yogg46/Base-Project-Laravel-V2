<div>
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link {{ Route::current()->getName() == 'dashboard' ? '':'collapsed'}}"
                href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

        </li>

        @if(Auth::user()->roles == 1)
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#profile" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-bounding-box"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profile" class="nav-content collapse
                        {{ Route::current()->getName() == 'profile' ? 'show':''}}
                        {{ Route::current()->getName() == 'ganti-password' ? 'show':''}}"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('profile') }}"
                        class="{{ Route::current()->getName() == 'profile' ? 'active':''}}">
                        <i class="bi bi-pencil-square"></i>Profil Pengguna
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('ganti-password') }}"
                        class="{{ Route::current()->getName() == 'ganti-password' ? 'active':''}}">
                        <i class="bi bi-file-lock"></i>Ganti Password
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a wire:navigate class="nav-link {{ Route::current()->getName() == 'setting' ? '':'collapsed'}}"
                href="{{ route('setting') }}">
                <i class="bi bi-gear"></i>
                <span>Setting Web/App</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#data-master" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Data Master</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="data-master" class="nav-content collapse
                        {{ Route::current()->getName() == 'kategori-instansi' ? 'show':''}}
                        {{ Route::current()->getName() == 'perangkat-daerah' ? 'show':''}}
                        {{ Route::current()->getName() == 'golongan-pangkat' ? 'show':''}}
                        {{ Route::current()->getName() == 'akun-internal' ? 'show':''}}
                        {{ Route::current()->getName() == 'akun-eksternal' ? 'show':''}}"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('kategori-instansi') }}"
                        class="{{ Route::current()->getName() == 'kategori-instansi' ? 'active':''}}">
                        <i class="bi bi-server"></i>Kategori Perangkat Daerah
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('perangkat-daerah') }}"
                        class="{{ Route::current()->getName() == 'perangkat-daerah' ? 'active':''}}">
                        <i class="bi bi-house"></i>Perangkat Daerah/Instansi
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('golongan-pangkat') }}"
                        class="{{ Route::current()->getName() == 'golongan-pangkat' ? 'active':''}}">
                        <i class="bi bi-layers"></i>Gol/Pangkat
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('akun-internal') }}"
                        class="{{ Route::current()->getName() == 'akun-internal' ? 'active':''}}">
                        <i class="bi bi-people"></i>Akun Internal
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('akun-eksternal') }}"
                        class="{{ Route::current()->getName() == 'akun-eksternal' ? 'active':''}}">
                        <i class="bi bi-person"></i>Akun Eksternal
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Route::current()->getName() == 'logactivity' ? '':'collapsed'}}"
                href="{{ route('logactivity') }}">
                <i class="bi bi-info-circle"></i>
                <span>Log Activity</span>
            </a>
        </li>




        @elseif(Auth::user()->roles == 2)
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#profile" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-bounding-box"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profile" class="nav-content collapse
                        {{ Route::current()->getName() == 'profile' ? 'show':''}}
                        {{ Route::current()->getName() == 'ganti-password' ? 'show':''}}"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('profile') }}"
                        class="{{ Route::current()->getName() == 'profile' ? 'active':''}}">
                        <i class="bi bi-pencil-square"></i>Profil Pengguna
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('ganti-password') }}"
                        class="{{ Route::current()->getName() == 'ganti-password' ? 'active':''}}">
                        <i class="bi bi-file-lock"></i>Ganti Password
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#data-master" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Data Master</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="data-master" class="nav-content collapse
                        {{ Route::current()->getName() == 'akun-internal' ? 'show':''}}
                        {{ Route::current()->getName() == 'widget' ? 'show':''}}
                        " data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('akun-internal') }}"
                        class="{{ Route::current()->getName() == 'akun-internal' ? 'active':''}}">
                        <i class="bi bi-people"></i>Akun Internal
                    </a>
                </li>
               
            </ul>
        </li>







        <li class="nav-item">
            <a class="nav-link {{ Route::current()->getName() == 'logactivity' ? '':'collapsed'}}"
                href="{{ route('logactivity') }}">
                <i class="bi bi-info-circle"></i>
                <span>Log Activity</span>
            </a>
        </li>

        @elseif(Auth::user()->roles == 3)
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#profile" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-bounding-box"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profile" class="nav-content collapse
                        {{ Route::current()->getName() == 'profile' ? 'show':''}}
                        {{ Route::current()->getName() == 'ganti-password' ? 'show':''}}"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('profile') }}"
                        class="{{ Route::current()->getName() == 'profile' ? 'active':''}}">
                        <i class="bi bi-pencil-square"></i>Profil Pengguna
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('ganti-password') }}"
                        class="{{ Route::current()->getName() == 'ganti-password' ? 'active':''}}">
                        <i class="bi bi-file-lock"></i>Ganti Password
                    </a>
                </li>
            </ul>
        </li>


        @elseif(Auth::user()->roles == 7)
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#profile" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-bounding-box"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profile" class="nav-content collapse
                        {{ Route::current()->getName() == 'profile' ? 'show':''}}
                        {{ Route::current()->getName() == 'ganti-password' ? 'show':''}}"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a wire:navigate href="{{ route('profile') }}"
                        class="{{ Route::current()->getName() == 'profile' ? 'active':''}}">
                        <i class="bi bi-pencil-square"></i>Profil Pengguna
                    </a>
                </li>
                <li>
                    <a wire:navigate href="{{ route('ganti-password') }}"
                        class="{{ Route::current()->getName() == 'ganti-password' ? 'active':''}}">
                        <i class="bi bi-file-lock"></i>Ganti Password
                    </a>
                </li>
            </ul>
        </li>

        @endif

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="nav-link collapsed" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); this.closest('form').submit();" aria-expanded="false">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </a>
            </form>
        </li>
    </ul>


</div>