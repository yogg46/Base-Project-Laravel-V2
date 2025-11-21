<div>
    @push('style')

    @endpush

    @if(Auth::user()->roles == 1)
        @livewire('services.dashboard.dash-super-admin')
    @elseif(Auth::user()->roles == 2)
        @livewire('services.dashboard.dash-admin')
    @elseif(Auth::user()->roles == 3)
        @livewire('services.dashboard.dash-user')
    @elseif(Auth::user()->roles == 7)
        @livewire('services.dashboard.dash-validator')
    @endif

    @push('script')
        <script type="text/javascript">
            $(document).ready(function() {
                @if(Session::has('SuksesLogin'))
                    //
                    Swal.fire({
                        icon: 'success',
                        title: '{{ Session::get('SuksesLogin') }}',
                        text: 'Selamat Datang',
                        showConfirmButton: true,
                        allowOutsideClick: false
                        // timer: 3000
                    });
                @endif
            });
        </script>
    @endpush
</div>
