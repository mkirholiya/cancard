</div>
</div>
</div>
</div>
        <!-- END layout-wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div data-simplebar class="h-100">
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->


        <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.select2-multiple').select2();
                $('.select2-single').select2();
            });

            function removebrochure(lang){
                 $('input[name="old'+lang+'"]').val('');
                 $('#'+lang+'link').attr('style','display:none');
                 var $wrap = $('#brochure-replace-wrap-' + lang);
                 if ($wrap.length) {
                     $wrap.addClass('d-none').find('input[type="checkbox"]').prop('checked', false);
                 }
            }
        </script>

        <!-- apexcharts -->
        <!-- <script src="{{ asset('backend/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
        <!-- Required datatable js -->

        <!-- dashboard init -->
       <!-- <script src="{{ asset('backend/assets/js/pages/dashboard.init.js') }}"></script>

        <!-- App js -->
        <script src="{{ asset('backend/assets/js/app.js') }}"></script>
        <script src="{{ URL::asset('backend/tinymce/tinymce.min.js') }}"></script>
        <script>
            var editor_config = {
              path_absolute : "/",
              selector: 'textarea#specification',
              relative_urls: false,
              plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table directionality",
                "emoticons template paste textpattern"
              ],
              toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media",
              file_picker_callback : function(callback, value, meta) {
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
                var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

                var cmsURL = '{{ asset('') }}laravel-filemanager-new?editor=' + meta.fieldname;
                if (meta.filetype == 'image') {
                  cmsURL = cmsURL + "&type=Images";
                } else {
                  cmsURL = cmsURL + "&type=Files";
                }

                tinyMCE.activeEditor.windowManager.openUrl({
                  url : cmsURL,
                  title : 'Filemanager',
                  width : x * 0.8,
                  height : y * 0.8,
                  resizable : "yes",
                  close_previous : "no",
                  onMessage: (api, message) => {
                    callback(message.content);
                  }
                });
              }
            };

            tinymce.init(editor_config);
          </script>
          <script>
  var editor_config = {
    path_absolute : "/",
    selector: 'textarea#shortdescription',
    relative_urls: false,
    plugins: [
      "advlist autolink lists link image charmap print preview hr anchor pagebreak",
      "searchreplace wordcount visualblocks visualchars code fullscreen",
      "insertdatetime media nonbreaking save table directionality",
      "emoticons template paste textpattern"
    ],
    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media",
    file_picker_callback : function(callback, value, meta) {
      var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
      var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

      var cmsURL = '{{ asset('') }}laravel-filemanager-new?editor=' + meta.fieldname;
      if (meta.filetype == 'image') {
        cmsURL = cmsURL + "&type=Images";
      } else {
        cmsURL = cmsURL + "&type=Files";
      }

      tinyMCE.activeEditor.windowManager.openUrl({
        url : cmsURL,
        title : 'Filemanager',
        width : x * 0.8,
        height : y * 0.8,
        resizable : "yes",
        close_previous : "no",
        onMessage: (api, message) => {
          callback(message.content);
        }
      });
    }
  };

  tinymce.init(editor_config);
</script>
<script>
  // Option description TinyMCE will be initialized when tab is shown
  var option_editor_config = {
    path_absolute : "/",
    selector: 'textarea#option_description_editor',
    height: 300,
    relative_urls: false,
    plugins: [
      "advlist autolink lists link image charmap print preview hr anchor pagebreak",
      "searchreplace wordcount visualblocks visualchars code fullscreen",
      "insertdatetime media nonbreaking save table directionality",
      "emoticons template paste textpattern"
    ],
    toolbar: "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
    file_picker_callback : function(callback, value, meta) {
      var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
      var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

      var cmsURL = '{{ asset('') }}laravel-filemanager-new?editor=' + meta.fieldname;
      if (meta.filetype == 'image') {
        cmsURL = cmsURL + "&type=Images";
      } else {
        cmsURL = cmsURL + "&type=Files";
      }

      tinyMCE.activeEditor.windowManager.openUrl({
        url : cmsURL,
        title : 'Filemanager',
        width : x * 0.8,
        height : y * 0.8,
        resizable : "yes",
        close_previous : "no",
        onMessage: (api, message) => {
          callback(message.content);
        }
      });
    }
  };

  // Initialize TinyMCE when Options Description tab is shown
  $(document).ready(function() {
    var optionDescriptionEditorsInitialized = false;

    // Bootstrap 5 tab event listener for Product Options tab
    $('button[data-bs-toggle="tab"][data-bs-target="#productoptions"], a[data-bs-toggle="tab"][href="#productoptions"]').on('shown.bs.tab', function (e) {
      console.log('Product Options tab shown');
      initializeOptionDescriptionEditors();
    });

    // Also try immediate initialization in case tab is already visible
    setTimeout(function() {
      if ($('#productoptions').hasClass('active') && !optionDescriptionEditorsInitialized) {
        console.log('Product Options tab is already active, initializing TinyMCE immediately');
        initializeOptionDescriptionEditors();
      }
    }, 100);

    // Fallback: Try initialization on click as well
    $('button[data-bs-toggle="tab"][data-bs-target="#productoptions"], a[data-bs-toggle="tab"][href="#productoptions"]').on('click', function (e) {
      setTimeout(function() {
        if (!optionDescriptionEditorsInitialized) {
          console.log('Click fallback: Initializing TinyMCE for .option_description elements');
          initializeOptionDescriptionEditors();
        }
      }, 50);
    });

    // Function to initialize option description editors
    function initializeOptionDescriptionEditors() {
      console.log('Checking for .option_description elements:', $('.option_description').length);
      if ($('.option_description').length > 0 && !optionDescriptionEditorsInitialized) {
        console.log('Initializing TinyMCE for .option_description elements');
        try {
          tinymce.init({
            selector: 'textarea.option_description',
            height: 200,
            relative_urls: false,
            plugins: [
              "advlist autolink lists link image charmap print preview hr anchor pagebreak",
              "searchreplace wordcount visualblocks visualchars code fullscreen",
              "insertdatetime media nonbreaking save table directionality",
              "emoticons template paste textpattern"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media",
            file_picker_callback : function(callback, value, meta) {
              var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
              var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

              var cmsURL = '{{ asset('') }}laravel-filemanager-new?editor=' + meta.fieldname;
              if (meta.filetype == 'image') {
                cmsURL = cmsURL + "&type=Images";
              } else {
                cmsURL = cmsURL + "&type=Files";
              }

              tinyMCE.activeEditor.windowManager.openUrl({
                url : cmsURL,
                title : 'Filemanager',
                width : x * 0.8,
                height : y * 0.8,
                resizable : "yes",
                close_previous : "no",
                onMessage: (api, message) => {
                  callback(message.content);
                }
              });
            }
          });
          optionDescriptionEditorsInitialized = true;
          console.log('TinyMCE for option descriptions initialized successfully');
        } catch (error) {
          console.error('Error initializing TinyMCE for option descriptions:', error);
        }
      }
    }

    // Sync TinyMCE content before form submission
    $('form').on('submit', function() {
      console.log('Form submission detected');
      // Sync all option description editors
      if (optionDescriptionEditorsInitialized) {
        console.log('Syncing all option description TinyMCE editors');
        tinymce.triggerSave();
      }
    });
  });
</script>
<script>
    $(document).ready(function () {
        $('#productname').change(function(e) {
          $.get('{{ route('checkproductslug') }}',
            { 'title': $(this).val() },
            function( data ) {
              $('#slug').val(data.slug);
            }
          );
        });

        $('#categoryname').change(function(e) {
            $.get('{{ route('checkcategoryslug') }}',
              { 'title': $(this).val() },
              function( data ) {
                $('#slug').val(data.slug);
              }
            );
        });
        $('#newstitle').change(function(e) {
            $.get('{{ route('checknewsslug') }}',
              { 'title': $(this).val() },
              function( data ) {
                $('#slug').val(data.slug);
              }
            );
        });
        $('#applicationname').change(function(e) {
            $.get('{{ route('checkapplicationslug') }}',
              { 'title': $(this).val() },
              function( data ) {
                $('#slug').val(data.slug);
              }
            );
        });
   });
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break;
 }
 @endif
</script>
<script src="{{ asset('backend/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script type="text/javascript">
    $( document ).ready(function() {
        $( ".deleteaction" ).click(function(e) {
            e.preventDefault();
            var link= $(this).attr("href");
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
              }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href= link;
                  Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                  )
                }
              })
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {

      // initialize the counter for textbox
      var x = 1;

      // handle click event on Add More button
      $('#addoptionrow').click(function (e) {
        e.preventDefault();
          x++; // increment the counter
          var newoptionhtml=``;

                            newoptionhtml='<div class="newoptionrow row">';

                            newoptionhtml=newoptionhtml+`<div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Option Name</label>
                                <input name="add_option_name[]" type="text" class="form-control option_name" value="" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Option Price</label>
                                <input name="add_option_price[]" type="text" class="form-control option_price" value="">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label><br>
                                <button type="button" class="btn btn-danger remove-lnk newoptionremovelnk" data-id="7">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="form-label">Option Description</label>
                                <textarea name="add_option_description[]" class="form-control option_description" rows="2"></textarea>
                            </div>
                        </div>
                        `;
                        newoptionhtml=newoptionhtml+'</div>';
          $('#appendnewoptions').append(newoptionhtml); // add input field

          // Initialize TinyMCE for the newly added option_description field
          setTimeout(function() {
            tinymce.init({
              selector: 'textarea.option_description',
              height: 200,
              relative_urls: false,
              plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table directionality",
                "emoticons template paste textpattern"
              ],
              toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media",
              file_picker_callback : function(callback, value, meta) {
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
                var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

                var cmsURL = '{{ asset('') }}laravel-filemanager-new?editor=' + meta.fieldname;
                if (meta.filetype == 'image') {
                  cmsURL = cmsURL + "&type=Images";
                } else {
                  cmsURL = cmsURL + "&type=Files";
                }

                tinyMCE.activeEditor.windowManager.openUrl({
                  url : cmsURL,
                  title : 'Filemanager',
                  width : x * 0.8,
                  height : y * 0.8,
                  resizable : "yes",
                  close_previous : "no",
                  onMessage: (api, message) => {
                    callback(message.content);
                  }
                });
              }
            });
            console.log('TinyMCE initialized for newly added option description field');
          }, 100);
      });

      // handle click event of the remove link
      $('#appendnewoptions').on("click", ".newoptionremovelnk", function (e) {
        e.preventDefault();
        $(this).closest('.newoptionrow').remove();  // remove input field
        x--; // decrement the counter
      })

    });
  </script>
   <script src="{{ asset('backend/assets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
        <!-- DataTables Buttons -->
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/buttons.print.min.js')}}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js')}}"></script>
        <script src="{{ asset('backend/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js')}}"></script>
        <!-- Datatable init js -->
        <script src="{{ asset('backend/assets/js/pages/datatables.init.js')}}"></script>
