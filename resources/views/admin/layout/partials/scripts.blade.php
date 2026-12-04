{{-- Classic scripts the DataTable lists need before Yajra's ->scripts() run (social-cart-app pattern).
     Everything else (forms, delete/status buttons, filters, Quill start-up) is in resources/js/admin.js. --}}
<script src="{{ asset('assets/admin/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/jquery.dataTables.min.js') }}"></script>
@stack('scripts')
