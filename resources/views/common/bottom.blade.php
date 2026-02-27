<!-- jQuery -->
<script src="{{  URL::asset('public/theme/plugins/jquery/jquery.min.js')}}"></script>

<!-- Bootstrap 4 -->
<script src="{{  URL::asset('public/theme/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/select2/js/select2.full.min.js')}}"></script>

<!-- jQuery UI 1.11.4 -->
<script src="{{  URL::asset('public/theme/plugins/jquery-ui/jquery-ui.min.js')}}"></script>

<!-- ChartJS -->
<script src="{{  URL::asset('public/theme/plugins/chart.js/Chart.min.js')}}"></script>
<!-- Sparkline -->
<script src="{{  URL::asset('public/theme/plugins/sparklines/sparkline.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{  URL::asset('public/theme/plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{  URL::asset('public/theme/plugins/moment/moment.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/daterangepicker/daterangepicker.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{  URL::asset('public/theme/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Summernote -->
<script src="{{  URL::asset('public/theme/plugins/summernote/summernote-bs4.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{  URL::asset('public/theme/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{  URL::asset('public/theme/dist/js/pages/dashboard.js')}}"></script>

<!-- jquery-validation -->
<script src="{{  URL::asset('public/theme/plugins/jquery-validation/jquery.validate.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/jquery-validation/additional-methods.min.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{  URL::asset('public/theme/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/jszip/jszip.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{  URL::asset('public/theme/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
<!-- Bootstrap Switch -->
<script src="{{  URL::asset('public/theme/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
 
<!-- AdminLTE App -->
<script src="{{  URL::asset('public/theme/dist/js/adminlte.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{  URL::asset('public/theme/dist/js/demo.js')}}"></script>
<!-- Ekko Lightbox -->
<script src="{{  URL::asset('public/theme/plugins/ekko-lightbox/ekko-lightbox.min.js')}}"></script>
<!-- bs-custom-file-input -->
<script src="{{  URL::asset('public/theme/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<!-- SweetAlert2 -->
<script src="{{  URL::asset('public/theme/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<script>
    $(function () {
        /*for sweetalert error end success message*/
        var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 5000
    });

   @if(@$success!="")
      Toast.fire({
        icon: 'success',
        title: "{{$success}}"
      })
    @endif
    @if(@$error!="")
      Toast.fire({
        icon: 'error',
        title: "{{$error}}"
      })
     @endif
     
     
  bsCustomFileInput.init();
  $(".alert-danger").show().delay(4000).fadeOut();
  $(".alert-success").show().delay(4000).fadeOut();
  
  setTimeout(function() { $("#success-alert").hide(); }, 4000);
  setTimeout(function() { $("#error-alert").hide(); }, 4000);
});
</script>
<script>
  $(function () {
    $(document).on('click', '[data-toggle="lightbox"]', function(event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true
      });
    });

    $('.filter-container').filterizr({gutterPixels: 3});
    $('.btn[data-filter]').on('click', function() {
      $('.btn[data-filter]').removeClass('active');
      $(this).addClass('active');
    });
  })
</script>
@stack('custom-scripts')
