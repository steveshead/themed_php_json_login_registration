    </div>
    <footer class="footer mt-auto py-3 bg-light shadow fixed-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <a href="index.php" class="text-uppercase text-decoration-none text-dark fs-4">Login System</a>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 mt-2">&copy; Copyright <?=date('Y')?> Company, Inc. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        // Common JavaScript functions can be placed here

        // Custom file input label update
        document.addEventListener('DOMContentLoaded', function() {
            const fileInputs = document.querySelectorAll('.custom-file-input input[type="file"]');

            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    if (this.files && this.files.length > 0) {
                        label.textContent = this.files[0].name;
                    } else {
                        label.textContent = 'Choose file';
                    }
                });
            });
        });

        <?php if (isset($pageScript)): ?>
        <?php echo $pageScript; ?>
        <?php endif; ?>
    </script>
    <script>
        const faviconTag = document.getElementById("faviconTag");
        const isDark = window.matchMedia("(prefers-color-scheme: dark)");

        const changeFavicon = () => {
            if (isDark.matches) faviconTag.href = "images/favicon/favicon_dark_theme.svg";
            else faviconTag.href = "images/favicon/favicon_light_theme.svg";
        };

        changeFavicon();

        setInterval(changeFavicon, 1000);
    </script>
</body>
</html>
