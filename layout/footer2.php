<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- assets plugin datatables -->
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.js"></script>

<!-- load fontawesome with cdn -->
<script defer src="https://use.fontawesome.com/releases/v6.7.2/js/all.js"></script>

<!-- load ckeditor cdn -->
<script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js"></script>


<script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connecter.php?command=QuickUpload&type=Files',
        height: '400px'
    });
</script>

<script>
    $(document).ready(function() {
        $('#table').DataTable();
});
</script>

</body>
</html>