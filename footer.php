</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const logoutLink = document.querySelector("a[href='logout.php']");
  if (logoutLink) {
    logoutLink.addEventListener('click', function(e) {
      if (!confirm('Yakin ingin logout?')) e.preventDefault();
    });
  }
</script>
</body>
</html>
