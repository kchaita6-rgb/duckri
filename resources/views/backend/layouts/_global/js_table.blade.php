{{--
  ไฟล์: resources/views/backend/layouts/_global/js_table.blade.php
  หน้าที่: Partial โหลดสคริปต์ DataTables พร้อมปลั๊กอิน Responsive, Export (JSZip/PDFMake/HTML5/Print) และ ColVis
--}}
<!-- DataTables  & Plugins -->
<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-buttons/js/dataTables.buttons.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/jszip/jszip.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/pdfmake/pdfmake.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/pdfmake/vfs_fonts.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-buttons/js/buttons.html5.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-buttons/js/buttons.print.min.js')  }}"></script>
<script src="{{ asset('backend/plugins/datatables-buttons/js/buttons.colVis.min.js')  }}"></script>
