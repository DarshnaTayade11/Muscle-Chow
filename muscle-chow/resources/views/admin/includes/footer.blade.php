<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
        <div class="mb-2 mb-md-0">
            &copy;
            <script>
                document.write(new Date().getFullYear());
            </script>,
            Muscle Chow All Rights Reserved. Designed by :
            <a href="https://www.sirsonite.com" target="_blank" class="footer-link fw-bolder">
                Sirsonite Solutions Pvt. Ltd
            </a>
        </div>
    </div>
</footer>
<!-- / Footer -->

<div class="content-backdrop fade"></div>
</div>
<!-- Content wrapper -->
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->


<!-- Core JS -->
<!-- <script src="{{ asset('sneatassets/assets/vendor/libs/jquery/jquery.js') }}"></script> -->
<!-- <script src="{{ asset('sneatassets/assets/vendor/libs/popper/popper.js') }}"></script> -->
<!-- <script src="{{ asset('sneatassets/assets/vendor/js/bootstrap.js') }}"></script> -->
<!-- <script src="{{ asset('sneatassets/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script> -->

<script src="{{ asset('sneatassets/assets/vendor/js/menu.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('sneatassets/assets/js/main.js') }}"></script>

<!-- GitHub Buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.3/js/dataTables.responsive.min.js"></script>

<!-- Export Dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.5/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.5/vfs_fonts.js"></script>

<script>
    $(document).ready(function () {

        var table = $('#myTable').DataTable({

            dom: 'Bfrtip',

            responsive: true,

            autoWidth: false,

            scrollX: false,

            paging: true,

            searching: true,

            info: true,

            lengthChange: true,

            buttons: [
                "copy",
                "csv",
                "excel",
                "pdf",
                "print",
                "colvis"
            ]

        });

        table.buttons().container().appendTo('#myTable_wrapper .col-md-6:eq(0)');

    });
</script>

</body>
</html>