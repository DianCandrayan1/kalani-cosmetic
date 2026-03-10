    </div><!-- end main col -->
</div><!-- end row -->
</div><!-- end container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss alert 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => bootstrap.Alert.getOrCreateInstance(el).close());
    }, 4000);
</script>
<footer class="text-center py-3 text-muted" style="font-size:.8rem">
    &copy; <?= date('Y') ?> <strong>Kalani Cosmetic</strong> &mdash; Sistem Manajemen Produk &amp; Stok
</footer>
</body>
</html>
