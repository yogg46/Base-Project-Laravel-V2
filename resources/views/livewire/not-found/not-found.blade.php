<div>
    <section >
        <div class="container">
            <div class="box">
                <img src="{{ asset('interface/not-found/img/notfound.png') }}" class="mb-3" style="height: 300px">
                {{-- <h2 class="mb-4">404</h2> --}}
                <h5>Halaman tidak ditemukan</h5>
                <button onclick="window.history.back();" class="btn btn-warning">Back</button>

            </div>
        </div>
    </section>

    @push('script')
        <script type="text/javascript">
            $(document).ready(function() {
                Swal.fire({
                    title: 'Mohon Tunggu...',
                    text: 'Mencari Halaman Yang Anda Minta',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    didOpen: () => {
                    Swal.showLoading();
                    }
                });
                setTimeout(() => {
                Swal.close();
                Swal.fire('Maaf !', 'Halaman Tidak Ditemukan.', 'warning');
                }, 2000);
            });
        </script>
    @endpush
</div>
