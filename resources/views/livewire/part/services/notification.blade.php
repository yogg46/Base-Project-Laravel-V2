<div class="nav-item dropdown">
    <a class="nav-link nav-icon" href="#" id="notifDropdown"
       role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span style="color:white"><i class="bi bi-bell"></i></span>
        <span class="badge bg-danger badge-number">0</span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications"
        aria-labelledby="notifDropdown">

        <li class="dropdown-header"><b>Pesan</b></li>
        <li><hr class="dropdown-divider"></li>

        <li class="dropdown-header text-start">
            Pesan
            <a href="#" wire:navigate>
                <span class="badge rounded-pill bg-primary p-2 ms-2">Tampilkan</span>
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>

        <li><hr class="dropdown-divider"></li>
        <li class="dropdown-footer">
            <a href="#" wire:navigate>
                <span class="badge rounded-pill bg-danger p-2 ms-2">Tampilkan Semua</span>
            </a>
        </li>
    </ul>
</div>
