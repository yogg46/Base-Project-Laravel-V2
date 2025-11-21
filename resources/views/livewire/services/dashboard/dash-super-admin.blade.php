<div>
    @push('style')

    @endpush

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Selamat Datang {{ ucwords(strtolower(\decrypted::decrypted(Auth::user()->user_name))) }}</h5>
                        <div class="row mt-3">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('script')

    @endpush
</div>
