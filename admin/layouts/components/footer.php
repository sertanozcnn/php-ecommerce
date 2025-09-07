<?php declare(strict_types=1); ?>

    </div>
</div>

<script src="<?php echo BASE_URL ?>dist-admin/js/scripts.js"></script>
<script src="<?php echo BASE_URL ?>dist-admin/js/custom.js"></script>

<?php if (!empty($error_message)): ?>
  <div id="snackbar" class="snackbar error">
    <?= htmlspecialchars($error_message) ?>
  </div>
<?php elseif (!empty($_SESSION['success_message'])): ?>
  <div id="snackbar" class="snackbar success">
    <?= htmlspecialchars($_SESSION['success_message']) ?>
  </div>
  <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Snackbar
    const snackbar = document.getElementById("snackbar");
    if (snackbar) {
        snackbar.classList.add("show");
        setTimeout(() => snackbar.classList.remove("show"), 4000);
    }

    // Form loading button
    const form = document.querySelector("form");
    const btn = document.getElementById("submitBtn");
    if (form && btn) {
        const btnText = document.getElementById("btnText");
        const btnLoader = document.getElementById("btnLoader");
        form.addEventListener("submit", () => {
            btn.disabled = true;
            if (btnText && btnLoader) {
                btnText.style.display = "none";
                btnLoader.style.display = "inline";
            }
        });
    }
});
</script>

</body>
</html>
