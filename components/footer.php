<?php
/**
 * Komponen footer: penutup dokumen HTML dan pemuatan skrip.
 *
 * @package PeminjamanAlat\Components
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>
    <footer class="app-footer">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                &copy; <?= date('Y') ?> <?= e(APP_LONGNAME) ?>
            </span>
            <span class="text-muted small">
                Uji Kompetensi Keahlian RPL &middot; Paket 1
            </span>
        </div>
    </footer>
</main>
</div><!-- /.app-shell -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
