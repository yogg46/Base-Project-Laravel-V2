<div>
    <div class="pagetitle">
        <h1>Widget</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Widget</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Widget</h5>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h6>Copy link berikut untuk menampilkan halaman agenda ruang internal pada display monitor
                                    {{-- <a href={{ route('display', ['id' => $instansi]) }} type="button" class="btn btn-success"><i class="bi bi-building"></i>&nbsp;Link</a></h6> --}}
                                <button class="btn btn-primary" data-url="{{ route('display', ['id' => $instansi]) }}" onclick="copyFromData(this)">
                                    Copy Link
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('script')
        <script>
            async function copyFromData(btn) {
            const text = btn.getAttribute('data-url');
            try {
                await navigator.clipboard.writeText(text);
                btn.innerText = 'Copied';
                setTimeout(() => btn.innerText = 'Copy Link', 1500);
            } catch (e) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed'; ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); btn.innerText = 'Copied'; }
                catch { alert('Gagal menyalin. Salin manual: ' + text); }
                document.body.removeChild(ta);
                setTimeout(() => btn.innerText = 'Copy Link', 1500);
            }
            }
        </script>
    @endpush
</div>
