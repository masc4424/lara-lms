/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;
var collapsedGroups = {};

// datatable (jquery)
window.onload = (function () {
  var dt_row_grouping_table = $('.dt-row-grouping'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------
  var groupColumn = 2;
  if (dt_row_grouping_table.length) {
    var groupingTable = dt_row_grouping_table.DataTable({
      order: [],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 25,
      rowGroup: {
        // Uses the 'row group' plugin
        dataSrc: 2,
        startRender: function(rows, group) {
          var collapsed = !!collapsedGroups[group];
          rows.nodes().each(function(r) {
            if (collapsed) {
              r.style.display = 'none';
            } else {
              r.style.display = '';
            }
          });
          var button = collapsed ? 'ti-chevron-right' : 'ti-chevron-down';
          // Add category name to the <tr>. NOTE: Hardcoded colspan
          return $('<tr/>')
            .append('<td colspan="8"><button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect me-3"><span class="ti '+button+'"></span></button> ' + group + ' (' + rows.count() + ')</td>')
            .attr('data-name', group)
            .toggleClass('collapsed', collapsed);
        }
      },
      lengthMenu: [25, 50, 75, 100],
      searching:false,
      paging:false,
      columnDefs: [
        { visible: false, targets: groupColumn },
      ],
      drawCallback: function (settings) {
        // var api = this.api();
        // var rows = api.rows({ page: 'current' }).nodes();
        // var last = null;

        // api
        //   .column(groupColumn, { page: 'current' })
        //   .data()
        //   .each(function (group, i) {
        //     if (last !== group) {
        //       $(rows)
        //         .eq(i)
        //         .before('<tr class="group"><td colspan="8">' + group + '</td></tr>');

        //       last = group;
        //     }
        //   });
      },
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['full_name'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });

    // Order by the grouping
    $('.dt-row-grouping tbody').on('click', 'tr.group', function () {
      var currentOrder = groupingTable.order()[0];
      if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        groupingTable.order([groupColumn, 'desc']).draw();
      } else {
        groupingTable.order([groupColumn, 'asc']).draw();
      }
    });

    $('.dt-row-grouping tbody').on('click', 'tr.dtrg-group', function() {
      var name = $(this).data('name');
      collapsedGroups[name] = !collapsedGroups[name];
      groupingTable.draw(false);
    });
  }

  loadSelect2();

  //this is delete record section
  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);


  

});


// Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
          loadTooltip();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  // validation
  $.validator.setDefaults({ 
    submitHandler: function(form){
      //return true;  
      //var data = $(form).serialize();alert(data);
      var formData = new FormData(document.getElementById("validation-form"));
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          console.log(response);
          $('.modal[data-id="commonModal"]').modal('hide');


          if(response.error) {
            Swal.fire({
              title: 'Warning',
              text:  response.error,
              //html:  ajaxError(response.error),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
            var newsuccessdetails = response.success_details  + '<span class="h6">Please review the log and validate the records before saving the data into the system.</span>';
            Swal.fire({
              title: response.success,
              html:  newsuccessdetails,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success)
              {
                window.location = response.redirect;
              }
              
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong. Please check the data in your file — some entries may be missing or incorrectly formatted.");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      role: {
      required: true,
      },
      formFile: {
      required: true,
      extension: 'xlsx'
      },
      academic_group_id: {
      required: true,
      },
      academic_struct_id: {
      required: true,
      }
    },
    messages: {
        role: {
        required: "Please select role",
        },
        formFile: {
          required: "Please upload file",
          extension:"Please upload a .xlsx file format",
        },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });



  /*$(document).on('change', '#role', function() {
    var role=$(this).val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    $.ajax({
      url: ajaxurl,
      data: {
        role: role
      },
      type: 'get',
      success: function(response) {
       //alert(response)
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });*/


  $(document).on('change', '#question_type_id', function() {
    //var role=$(this).val();
    $("#exporttemplate").addClass('disablehref');
   
    var question_type_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    if(question_type_id)
    {


    
      $.ajax({
        url: ajaxurl,
        data: {
          question_type_id : question_type_id,
         
          slug:'question'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").attr('href', response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }


  });

  $(document).on('change', '#role', function() {
    //var role=$(this).val();
    var role=$(this).find(":selected").text();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    
    $.ajax({
      url: ajaxurl,
      data: {
        role: role,
        slug:'staff'
      },
      type: 'get',
      success: function(response) {
        $("#exporttemplate").removeClass('disablehref');
        $("#exporttemplate").attr('href', response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $(document).on('change','#program_id',function(){
    //var role=$(this).val();
    var program_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    
    if (program_id) {
      $.ajax({
        url: ajaxurl,
        data: {
          program_id: program_id,
          slug:'student'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").attr('href', response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });

  $(document).on('change','#program_id_student_modify',function(){
    //var role=$(this).val();
    var program_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    var term_id=$('#term_id').find(":selected").val();
    var university_program_id=$('#university_program_id').find(":selected").val();
    
    if (program_id) {
      $.ajax({
        url: ajaxurl,
        data: {
          program_id: program_id,
          term_id:term_id,
          university_program_id:university_program_id,
          slug:'student_bulk_data_modify'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").attr('href', response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });


  $(document).on('change','#section, #group_id, #term_id_1, #program, #course, #start_date, #end_date, #exclude_data',function(){
   
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    var term_id=$('#term_id_1').find(":selected").val();
    var university_program=$('#university_program').find(":selected").val();
    var program=$('#program').find(":selected").val();
    var course=$('#course').find(":selected").val();
    var section=$('#section').find(":selected").val();
    var group_id=$('#group_id').find(":selected").val();
    var start_date=$('#start_date').val();
    var end_date=$('#end_date').val();
    var exclude_data =$('#exclude_data').val();
    console.log(ajaxurl);
    if (section || group_id) {

      setTimeout(function(e){
          $.ajax({
          url: ajaxurl,
          data: {
            program_id: program,
            term_id:term_id,
            university_program_id:university_program,
            course_id:course,
            section_id:section,
            group_id:group_id,
            start_date:start_date,
            end_date:end_date,
            exclude_data:exclude_data,
            slug:'student_class_attendance'
          },
          type: 'get',
          success: function(response) {
            $("#exporttemplate").removeClass('disablehref');
            $("#exporttemplate").attr('href', response);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }, 1500);
      

    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });


  $(document).on('change','#examinationschedule_id, #routine_term_id_1, #exam_routine_university_program, #exam_routine_program, #exclude_existing_data',function(){
   
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    //var examinationschedule_id = $(this).val();
    var university_program = $('#exam_routine_university_program').find(":selected").val();
    var examinationschedule_id = $('#examinationschedule_id').find(":selected").val();
    var term_id_1 = $('#routine_term_id_1').find(":selected").val();
    var program = $('#exam_routine_program').find(":selected").val();
    var exclude_existing_data = $('#exclude_existing_data').find(":selected").val();
    console.log(examinationschedule_id, university_program, term_id_1, program);
    if (examinationschedule_id != null && university_program != null && term_id_1 != null && program != null) {

      setTimeout(function(e){
          $.ajax({
          url: ajaxurl,
          data: {
            examinationschedule_id: examinationschedule_id,university_program:university_program,term_id:term_id_1,program:program,exclude_existing_data:exclude_existing_data,
            slug:'exam_routine'
          },
          type: 'get',
          success: function(response) {
            $("#exporttemplate").removeClass('disablehref');
            $("#exporttemplate").attr('href', response);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }, 1500);
      

    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });

  $(document).on('change', '#examinationschedule_seatmat_id, #term_id_1, #seat_mat_university_program, #seat_mat_program',function(){
   
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    //var examinationschedule_id = $(this).val();
    var university_program=$('#seat_mat_university_program').find(":selected").val();
    var examinationschedule_id=$('#examinationschedule_seatmat_id').find(":selected").val();
    var term_id_1=$('#term_id_1').find(":selected").val();
    var program=$('#seat_mat_program').find(":selected").val();
    var total_room = $('#total_room').val();
    console.log(ajaxurl);
    if (examinationschedule_id != null && university_program != null && term_id_1 != null && program != null) {

      setTimeout(function(e){
          $.ajax({
          url: ajaxurl,
          data: {
            examinationschedule_id: examinationschedule_id,university_program:university_program,term_id:term_id_1,program:program,total_room:total_room,
            slug:'seat_matrix'
          },
          type: 'get',
          success: function(response) {
            $("#exporttemplate").removeClass('disablehref');
            $("#exporttemplate").attr('href', response);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }, 1500);
      

    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });

  $(document).on('keyup','#total_room', function(){
   
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    //var examinationschedule_id = $(this).val();
    var university_program=$('#seat_mat_university_program').find(":selected").val();
    var examinationschedule_id=$('#examinationschedule_seatmat_id').find(":selected").val();
    var term_id_1=$('#term_id_1').find(":selected").val();
    var program=$('#seat_mat_program').find(":selected").val();
    var total_room = $('#total_room').val();
    console.log(ajaxurl);
    if (examinationschedule_id != null && university_program != null && term_id_1 != null && program != null) {

      setTimeout(function(e){
          $.ajax({
          url: ajaxurl,
          data: {
            examinationschedule_id: examinationschedule_id,university_program:university_program,term_id:term_id_1,program:program,total_room:total_room,
            slug:'seat_matrix'
          },
          type: 'get',
          success: function(response) {
            $("#exporttemplate").removeClass('disablehref');
            $("#exporttemplate").attr('href', response);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }, 1500);
      

    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });


  /*get hierarch_tagging*/
  $('.modal-body').on('change','.hierarch_tagging',function() {
    var hierarch_tagging = $(this);
    var row = $(this).attr('data-row');

    $('#dynamic_course_Structure_'+row).html('');

    var dataSet = '';

    var course_id = $(this).val();
   
    //var urlLike = "{{route('ajax.getHierarchTagging')}}";
    var urlLike = $(this).attr('next-url');

    console.log(urlLike);
    if(course_id){
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",
        url: urlLike,
        data: {course_id:course_id,row:row},
        success:function(data) {
          
        $('#dynamic_course_Structure_'+row).append(data);
          
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
  });



  /*Course structure label changing*/
  $('.modal-body').on('change','.course_struct_opt',function() {
    var course_struct_opt = $(this);
    var row = $(this).attr('data-row');
    console.log(row);

    var child = $(this).attr('data-child');
    var first_child = child;
    var parent = $(this).attr('data-parent');
    var course_template_id = $(this).attr('data-course_template_id');
    var course_id = $(this).attr('data-course');

    var parent_course_structure_id = $(this).val();

    var child_id_val_opt = 'label_'+row+'_'+child;

    var child_id_val = 'label_'+row+'_'+child;

    var urlLike = $(this).attr('next-url');


    /*Empty child label option*/

    var fb = 0;
    while(child != 0)
    {
    
      $('#'+child_id_val).empty();
      child = $('#'+child_id_val).attr('data-child');
      child_id_val = 'label_'+row+'_'+child;
      
      /*fource brack*/
    }
   
    //var urlLike = "{{route('ajax.getCourseStructChildOpt')}}";alert(urlLike);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {course_id:course_id,child:first_child,parent_course_structure_id:parent_course_structure_id},
      success:function(data) {
        $('#'+child_id_val_opt).append('<option value="" selected>Select a Option</option>');
        $.each(data, function(i, v){
            $('#'+child_id_val_opt).append('<option value="'+v.course_structure_id+'">'+v.title+'</option>');
          });
        
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });


  $(document).on('change','#university_program_id',function(){
    var university_program_id=$(this).find(":selected").val();
    var ajaxurl=$(this).data('next-url');
    $.ajax({
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      type: 'post',
      url: ajaxurl,
      data: {
        university_program_id: university_program_id
      }, 
      success: function(response) {
        //$('#program_course_id').html(response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });

  });


  $(document).on('change','#program_course_id',function(){
    var program_course_id=$(this).find(":selected").val();
    $('#course_id').val(program_course_id);
    var ajaxurl=$(this).data('url');
    $.ajax({
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      type: 'post',
      url: ajaxurl,
      data: {
        program_course_id: program_course_id
      },
      
      success: function(response) {
        $('#course_section_id').html(response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });

  });

  $(document).on('change','#course_section_id',function(){
    var course_section_id=$(this).find(":selected").val();
    $('#section_id').val(course_section_id);

  });


$(document).on('change', '#course_criteria_term_id', function() {
    //var role=$(this).val();
    $("#exporttemplate").addClass('disablehref');
   
    var term_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    if(term_id)
    {


    
      $.ajax({
        url: ajaxurl,
        data: {
          term_id : term_id,
         
          slug:'course_criteria'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").attr('href',response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }


  });


