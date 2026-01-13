</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Script biar sidebar aktif otomatis warnanya biru
    const currentLocation = location.href;
    const menuItem = document.querySelectorAll('a.nav-link');
    const menuLength = menuItem.length;
    for (let i = 0; i < menuLength; i++) {
        if (menuItem[i].href === currentLocation) {
            menuItem[i].className = "nav-link active bg-primary text-white shadow";
        }
    }
</script>
</body>

</html>