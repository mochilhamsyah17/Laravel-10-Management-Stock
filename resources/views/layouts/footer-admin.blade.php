</body>

</html><!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Custom Scripts -->
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#topping_ids').select2({
            placeholder: 'Pilih Topping',
            allowClear: true,
            width: '100%',
            theme: 'bootstrap-5'
        });

        // Sidebar Toggle
        const sidebarToggler = document.querySelector('.sidebar-toggler');
        const sidebar = document.querySelector('.sidebar');

        if (sidebarToggler && sidebar) {
            sidebarToggler.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnToggler = sidebarToggler.contains(event.target);

                if (!isClickInsideSidebar && !isClickOnToggler && sidebar.classList.contains('active')) {
                    if (window.innerWidth <= 1024) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        }
    });

    // Loader
    $(window).on('load', function() {
        setTimeout(function() {
            $('.loader-wrapper').fadeOut('slow', function() {
                $('html, body').removeClass('loading').css('overflow', 'auto');
            });
        }, 500);
    });

    // Disable Submit Button
    function disableSubmitButton(form) {
        const button = form.querySelector('#submitButton');
        if (button) {
            button.disabled = true;
            button.textContent = 'Memproses...';
            button.style.opacity = '0.7';
            button.style.cursor = 'not-allowed';
        }
    }
</script>

@yield('scripts')
</body>

</html>