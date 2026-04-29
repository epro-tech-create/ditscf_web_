</main>

<footer>
  &copy; <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');

toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('open');
});
</script>

</body>
</html>
