<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toast Notification Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toast configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                background: '#2D5A3D',
                color: '#ffffff'
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                background: '#B91C1C',
                color: '#ffffff',
                timer: 4000
            });
        @endif

        @if(session('warning'))
            Toast.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: @json(session('warning')),
                background: '#B45309',
                color: '#ffffff',
                timer: 4000
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: 'Informasi',
                text: @json(session('info')),
                background: '#57534E',
                color: '#ffffff'
            });
        @endif

        @if($errors->any())
            // For validation errors, show as regular popup (not toast) for better visibility
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: '<div class="text-left"><p class="mb-2">Mohon periksa kembali input Anda:</p><ul class="list-disc list-inside text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626',
                position: 'center',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp animate__faster'
                }
            });
        @endif
    });
</script>

<!-- Custom Toast Styles -->
<style>
    .swal2-container.swal2-top-end {
        padding: 1rem 1.25rem !important;
    }

    .swal2-toast {
        padding: 0.75rem 1rem !important;
        box-shadow: 0 4px 12px rgba(28, 25, 23, 0.12) !important;
        border-radius: 0.5rem !important;
        font-size: 0.875rem !important;
        max-width: calc(100vw - 2.5rem) !important;
    }
    
    .swal2-toast .swal2-title {
        font-size: 1rem !important;
        font-weight: 600 !important;
        margin: 0 0 0.25rem 0 !important;
    }
    
    .swal2-toast .swal2-html-container {
        font-size: 0.875rem !important;
        margin: 0 !important;
    }
    
    .swal2-toast .swal2-icon {
        width: 2rem !important;
        height: 2rem !important;
        margin: 0 0.75rem 0 0 !important;
    }
    
    .swal2-toast .swal2-timer-progress-bar {
        background: rgba(255, 255, 255, 0.5) !important;
    }
</style>
