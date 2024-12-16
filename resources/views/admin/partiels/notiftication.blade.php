<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session()->has('success') || session()->has('error'))
    <script>
        var title = "{{ session('success') ? __('keywords.success') : __('keywords.error') }}";
        var icon = "{{ session('success') ? 'success' : 'error' }}";
        var msg = "{{ session('success') ? session('success') : session('error') }}";
        Swal.fire({
            icon: this.icon,
            title: this.title,
            text: this.msg,
            timer: 3000,
            showConfirmButton: false
        });
    </script>
@endif
<script>
    window.addEventListener('notify', event => {
        Swal.fire({
            icon: event.detail[0].type,
            title: event.detail[0].type === 'success' ? "{{ __('keywords.success') }}" :
                "{{ __('keywords.error') }}",
            text: event.detail[0].message,
            timer: 3000,
            showConfirmButton: false
        });
    });
</script>
