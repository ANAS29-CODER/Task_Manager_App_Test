<!-- CoreUI and necessary plugins-->
@if (!isset($coreubundel) || $coreubundel == true)
    <script src="{{ url('assets/vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>
@endif
<!--[if IE]><!-->
<script src="{{ url('assets/vendors/@coreui/icons/js/svgxuse.min.js') }}"></script>
<!--<![endif]-->
<script src="{{ url('assets/js/js-public.min.js') }}"></script>
<script src="{{ url('assets/js/jstrap.min.js') }}"></script>
<script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>


<script>

</script>

@yield('js-code')
