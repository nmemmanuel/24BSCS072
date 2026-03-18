<?php
// admin/views/layout.php is the START of HTML.
// This file (admin/views/layout_end.php) closes the admin content div.
?>
    </div><!-- /p-6 -->
</div><!-- /admin-content -->

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
// Admin-specific JS
document.addEventListener('DOMContentLoaded', () => {
    // Confirm delete dialogs
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm(btn.dataset.confirm)) e.preventDefault();
        });
    });
});
</script>
</body>
</html>
