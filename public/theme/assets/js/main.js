/**
 * Main
 */

'use strict';

let isRtl = window.Helpers.isRtl(),
  isDarkStyle = window.Helpers.isDarkStyle(),
  menu,
  animate,
  dtTable,
  isHorizontalLayout = false;

let modal_ajax_loader = '<div class="d-flex align-items-center justify-content-md-between justify-content-start flex-column gap-4 mb-3">\
  <div class="sk-wave sk-primary">\
    <div class="sk-wave-rect"></div>\
    <div class="sk-wave-rect"></div>\
    <div class="sk-wave-rect"></div>\
    <div class="sk-wave-rect"></div>\
    <div class="sk-wave-rect"></div>\
  </div>\
</div>';

if (document.getElementById('layout-menu')) {
  isHorizontalLayout = document.getElementById('layout-menu').classList.contains('menu-horizontal');
}

(function () {
  setTimeout(function () {
    window.Helpers.initCustomOptionCheck();
  }, 1000);

  // Hide loader when page is fully loaded
  window.addEventListener("load", function() {
    if (document.getElementById("arivooContent")) {
      document.getElementById("arivooContent").removeAttribute("style");
      if($(document).find('.datatables-ajax').length == 0 && $(document).find('.datatables-ajax-e').length == 0) {
        document.getElementById("arivooLoader").style.display = "none";
      } else {
        setTimeout(function () {
          document.getElementById("arivooLoader").style.display = "none";
        }, 10000);
      }
    }
 });

  if (typeof Waves !== 'undefined') {
    Waves.init();
    Waves.attach(".btn[class*='btn-']:not([class*='btn-outline-']):not([class*='btn-label-'])", ['waves-light']);
    Waves.attach("[class*='btn-outline-']");
    Waves.attach("[class*='btn-label-']");
    Waves.attach('.pagination .page-item .page-link');
  }

  // Initialize menu
  //-----------------

  let layoutMenuEl = document.querySelectorAll('#layout-menu');
  layoutMenuEl.forEach(function (element) {
    menu = new Menu(element, {
      orientation: isHorizontalLayout ? 'horizontal' : 'vertical',
      closeChildren: isHorizontalLayout ? true : false,
      // ? This option only works with Horizontal menu
      showDropdownOnHover: localStorage.getItem('templateCustomizer-' + templateName + '--ShowDropdownOnHover') // If value(showDropdownOnHover) is set in local storage
        ? localStorage.getItem('templateCustomizer-' + templateName + '--ShowDropdownOnHover') === 'true' // Use the local storage value
        : window.templateCustomizer !== undefined // If value is set in config.js
        ? window.templateCustomizer.settings.defaultShowDropdownOnHover // Use the config.js value
        : true // Use this if you are not using the config.js and want to set value directly from here
    });
    // Change parameter to true if you want scroll animation
    window.Helpers.scrollToActive((animate = false));
    window.Helpers.mainMenu = menu;
  });

  // Initialize menu togglers and bind click on each
  let menuToggler = document.querySelectorAll('.layout-menu-toggle');
  menuToggler.forEach(item => {
    item.addEventListener('click', event => {
      event.preventDefault();
      window.Helpers.toggleCollapsed();
      // Enable menu state with local storage support if enableMenuLocalStorage = true from config.js
      if (config.enableMenuLocalStorage && !window.Helpers.isSmallScreen()) {
        try {
          localStorage.setItem(
            'templateCustomizer-' + templateName + '--LayoutCollapsed',
            String(window.Helpers.isCollapsed())
          );
          // Update customizer checkbox state on click of menu toggler
          let layoutCollapsedCustomizerOptions = document.querySelector('.template-customizer-layouts-options');
          if (layoutCollapsedCustomizerOptions) {
            let layoutCollapsedVal = window.Helpers.isCollapsed() ? 'collapsed' : 'expanded';
            layoutCollapsedCustomizerOptions.querySelector(`input[value="${layoutCollapsedVal}"]`).click();
          }
        } catch (e) {}
      }
    });
  });

  // Menu swipe gesture

  // Detect swipe gesture on the target element and call swipe In
  window.Helpers.swipeIn('.drag-target', function (e) {
    window.Helpers.setCollapsed(false);
  });

  // Detect swipe gesture on the target element and call swipe Out
  window.Helpers.swipeOut('#layout-menu', function (e) {
    if (window.Helpers.isSmallScreen()) window.Helpers.setCollapsed(true);
  });

  // Display in main menu when menu scrolls
  let menuInnerContainer = document.getElementsByClassName('menu-inner'),
    menuInnerShadow = document.getElementsByClassName('menu-inner-shadow')[0];
  if (menuInnerContainer.length > 0 && menuInnerShadow) {
    menuInnerContainer[0].addEventListener('ps-scroll-y', function () {
      if (this.querySelector('.ps__thumb-y').offsetTop) {
        menuInnerShadow.style.display = 'block';
      } else {
        menuInnerShadow.style.display = 'none';
      }
    });
  }

  // Update light/dark image based on current style
  function switchImage(style) {
    if (style === 'system') {
      if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        style = 'dark';
      } else {
        style = 'light';
      }
    }
    const switchImagesList = [].slice.call(document.querySelectorAll('[data-app-' + style + '-img]'));
    switchImagesList.map(function (imageEl) {
      const setImage = imageEl.getAttribute('data-app-' + style + '-img');
      imageEl.src = assetsPath + 'img/' + setImage; // Using window.assetsPath to get the exact relative path
    });
  }

  //Style Switcher (Light/Dark/System Mode)
  let styleSwitcher = document.querySelector('.dropdown-style-switcher');

  // Set style on click of style switcher item if template customizer is enabled
  if (window.templateCustomizer && styleSwitcher) {
    // Get style from local storage or use 'system' as default
    let storedStyle =
      localStorage.getItem('templateCustomizer-' + templateName + '--Style') ||
      window.templateCustomizer.settings.defaultStyle;

    let styleSwitcherItems = [].slice.call(styleSwitcher.children[1].querySelectorAll('.dropdown-item'));
    styleSwitcherItems.forEach(function (item) {
      item.addEventListener('click', function () {
        let currentStyle = this.getAttribute('data-theme');
        if (currentStyle === 'light') {
          window.templateCustomizer.setStyle('light');
        } else if (currentStyle === 'dark') {
          window.templateCustomizer.setStyle('dark');
        } else {
          window.templateCustomizer.setStyle('system');
        }
      });
    });

    // Update style switcher icon based on the stored style

    const styleSwitcherIcon = styleSwitcher.querySelector('i');

    if (storedStyle === 'light') {
      styleSwitcherIcon.classList.add('ti-sun');
      new bootstrap.Tooltip(styleSwitcherIcon, {
        title: 'Light Mode',
        fallbackPlacements: ['bottom']
      });
    } else if (storedStyle === 'dark') {
      styleSwitcherIcon.classList.add('ti-moon');
      new bootstrap.Tooltip(styleSwitcherIcon, {
        title: 'Dark Mode',
        fallbackPlacements: ['bottom']
      });
    } else {
      styleSwitcherIcon.classList.add('ti-device-desktop');
      new bootstrap.Tooltip(styleSwitcherIcon, {
        title: 'System Mode',
        fallbackPlacements: ['bottom']
      });
    }

    // Run switchImage function based on the stored style
    switchImage(storedStyle);
  }

  // Internationalization (Language Dropdown)
  // ---------------------------------------

  if (typeof i18next !== 'undefined' && typeof i18NextHttpBackend !== 'undefined') {
    // i18next
    //   .use(i18NextHttpBackend)
    //   .init({
    //     lng: 'en',
    //     debug: false,
    //     fallbackLng: 'en',
    //     backend: {
    //       loadPath: assetsPath + '/assets/json/locales/{{lng}}.json'
    //     },
    //     returnObjects: true
    //   })
    //   .then(function (t) {
    //     localize();
    //   });
  }

  let languageDropdown = document.getElementsByClassName('dropdown-language');

  if (languageDropdown.length) {
    let dropdownItems = languageDropdown[0].querySelectorAll('.dropdown-item');

    for (let i = 0; i < dropdownItems.length; i++) {
      dropdownItems[i].addEventListener('click', function () {
        let currentLanguage = this.getAttribute('data-language');

        for (let sibling of this.parentNode.children) {
          sibling.classList.remove('selected');
        }
        this.classList.add('selected');

        i18next.changeLanguage(currentLanguage, (err, t) => {
          if (err) return console.log('something went wrong loading', err);
          localize();
        });
      });
    }
  }

  function localize() {
    let i18nList = document.querySelectorAll('[data-i18n]');
    // Set the current language in dd
    let currentLanguageEle = document.querySelector('.dropdown-item[data-language="' + i18next.language + '"]');

    if (currentLanguageEle) {
      currentLanguageEle.click();
    }

    i18nList.forEach(function (item) {
      item.innerHTML = i18next.t(item.dataset.i18n);
    });
  }

  // Notification
  // ------------
  const notificationMarkAsReadAll = document.querySelector('.dropdown-notifications-all');
  const notificationMarkAsReadList = document.querySelectorAll('.dropdown-notifications-read');

  // Notification: Mark as all as read
  if (notificationMarkAsReadAll) {
    notificationMarkAsReadAll.addEventListener('click', event => {
      notificationMarkAsReadList.forEach(item => {
        item.closest('.dropdown-notifications-item').classList.add('marked-as-read');
      });
    });
  }
  // Notification: Mark as read/unread onclick of dot
  if (notificationMarkAsReadList) {
    notificationMarkAsReadList.forEach(item => {
      item.addEventListener('click', event => {
        item.closest('.dropdown-notifications-item').classList.toggle('marked-as-read');
      });
    });
  }

  // Notification: Mark as read/unread onclick of dot
  const notificationArchiveMessageList = document.querySelectorAll('.dropdown-notifications-archive');
  notificationArchiveMessageList.forEach(item => {
    item.addEventListener('click', event => {
      item.closest('.dropdown-notifications-item').remove();
    });
  });

  // Init helpers & misc
  // --------------------

  // Init BS Tooltip
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Card close
  const closeElementList = [].slice.call(document.querySelectorAll('.card-close'));
  // --------------------------------------------------------------------
  if (closeElementList) {
    closeElementList.map(function (closeElement) {
      closeElement.addEventListener('click', event => {
        event.preventDefault();
        closeElement.closest('.card').classList.add('d-none');
      });
    });
  }



  // Accordion active class
  const accordionActiveFunction = function (e) {
    if (e.type == 'show.bs.collapse' || e.type == 'show.bs.collapse') {
      e.target.closest('.accordion-item').classList.add('active');
    } else {
      e.target.closest('.accordion-item').classList.remove('active');
    }
  };

  const accordionTriggerList = [].slice.call(document.querySelectorAll('.accordion'));
  const accordionList = accordionTriggerList.map(function (accordionTriggerEl) {
    accordionTriggerEl.addEventListener('show.bs.collapse', accordionActiveFunction);
    accordionTriggerEl.addEventListener('hide.bs.collapse', accordionActiveFunction);
  });

  // If layout is RTL add .dropdown-menu-end class to .dropdown-menu
  // if (isRtl) {
  //   Helpers._addClass('dropdown-menu-end', document.querySelectorAll('#layout-navbar .dropdown-menu'));
  // }

  // Auto update layout based on screen size
  window.Helpers.setAutoUpdate(true);

  // Toggle Password Visibility
  window.Helpers.initPasswordToggle();

  // Speech To Text
  window.Helpers.initSpeechToText();

  // Init PerfectScrollbar in Navbar Dropdown (i.e notification)
  window.Helpers.initNavbarDropdownScrollbar();

  // On window resize listener
  // -------------------------
  window.addEventListener(
    'resize',
    function (event) {
      // Hide open search input and set value blank
      if (window.innerWidth >= window.Helpers.LAYOUT_BREAKPOINT) {
        if (document.querySelector('.search-input-wrapper')) {
          document.querySelector('.search-input-wrapper').classList.add('d-none');
          document.querySelector('.search-input').value = '';
        }
      }
      // Horizontal Layout : Update menu based on window size
      let horizontalMenuTemplate = document.querySelector("[data-template^='horizontal-menu']");
      if (horizontalMenuTemplate) {
        setTimeout(function () {
          if (window.innerWidth < window.Helpers.LAYOUT_BREAKPOINT) {
            if (document.getElementById('layout-menu')) {
              if (document.getElementById('layout-menu').classList.contains('menu-horizontal')) {
                menu.switchMenu('vertical');
              }
            }
          } else {
            if (document.getElementById('layout-menu')) {
              if (document.getElementById('layout-menu').classList.contains('menu-vertical')) {
                menu.switchMenu('horizontal');
              }
            }
          }
        }, 100);
      }
    },
    true
  );

  // Manage menu expanded/collapsed with templateCustomizer & local storage
  //------------------------------------------------------------------

  // If current layout is horizontal OR current window screen is small (overlay menu) than return from here
  if (isHorizontalLayout || window.Helpers.isSmallScreen()) {
    return;
  }

  // If current layout is vertical and current window screen is > small

  // Auto update menu collapsed/expanded based on the themeConfig
  if (typeof TemplateCustomizer !== 'undefined') {
    if (window.templateCustomizer.settings.defaultMenuCollapsed) {
      window.Helpers.setCollapsed(true, false);
    }
  }

  // Manage menu expanded/collapsed state with local storage support If enableMenuLocalStorage = true in config.js
  if (typeof config !== 'undefined') {
    if (config.enableMenuLocalStorage) {
      try {
        if (
          localStorage.getItem('templateCustomizer-' + templateName + '--LayoutCollapsed') !== null &&
          localStorage.getItem('templateCustomizer-' + templateName + '--LayoutCollapsed') !== 'false'
        )
          window.Helpers.setCollapsed(
            localStorage.getItem('templateCustomizer-' + templateName + '--LayoutCollapsed') === 'true',
            false
          );
      } catch (e) {}
    }
  }

  $(document).on('input', '.only-number', function() {
    var value = $(this).val();
    var dataLength = parseInt($(this).attr('data-length'));
    var onlyNumberValue = value.replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi, '');
    $(this).val(onlyNumberValue);
  
    if ($.trim($(this).val()).length >= dataLength) {
        value = value.slice(0, dataLength);
        $(this).val(value);
    }
  });
  
  $(document).on('input', '.only-text', function() {
    var value = $(this).val();
    var onlyTextValue = value.replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",<>\{\}\[\]\\\/]/gi, '');
    $(this).val(onlyTextValue);
  });
  
  $(document).on('input', '.only-text-number', function() {
    var value = $(this).val();
    var onlyTextValue = value.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
    $(this).val(onlyTextValue);
  });
  
  $(document).on('input', '.only-text-spl-char', function() {
    var value = $(this).val();
    var onlyTextValue = value.replace(/[0-9]/gi, '');
    $(this).val(onlyTextValue);
  });

  if($('#detail').length>0) {
    initCkeditor('detail');
  }

  $('form:not(".submit-no-disable")').submit(function () {
    if ($(this).valid()) {
      $(':submit').attr('disabled', 'disabled');
    }
  });

  window.setTimeout(function(){
    $(".alert").fadeTo(300,0).slideUp(2000, function(){
      $(this).remove();
    });
  },20000);

  let isExamStart = sessionStorage.getItem("isExamStart");
  if(isExamStart == 'y') {
    sessionStorage.setItem("isExamStart", "n");
  }

  function GetTextFromHtml(html) {  
    var dv = document.createElement("DIV");  
    dv.innerHTML = html;  
    return dv.textContent || dv.innerText || "";  
  }

  $.validator.addMethod("ckeditorQuestionOptionRequired", function(value, element) {
    var valid = true;
    $('textarea[name="option[]"]').each(function() {
      var idname = $(this).attr('id');
      var editor = CKEDITOR.instances[idname];
      if(typeof editor == 'undefined')
      {
        var ckValue = $(this).val();
        if(ckValue == '') {
          valid = false;
        }
      }
      else
      {
        var ckValue = editor.getData();
        if (ckValue.length === 0) {
          $('#cke_'+idname).addClass('form-control is-invalid');
          editor.focus();
          valid = false;
        } else {
          $('#cke_'+idname).removeClass('form-control is-invalid');
          $(element).val(editor.getData());
        }
      }
    });
    return valid;
  }, "All options are mandatory.");

  $.validator.addMethod("ckrequired", function (value, element) {  
    var idname = $(element).attr('id');  
    var editor = CKEDITOR.instances[idname];  
    var ckValue = GetTextFromHtml(editor.getData()).replace(/<[^>]*>/gi, '').trim();  
    if ($(element).val() == '') {  
    //if empty or trimmed value then remove extra spacing to current control  
      $(element).val(''); 
      $('#cke_'+idname).addClass('form-control is-invalid');
      editor.focus();
    } else {  
    //If not empty then leave the value as it is 
      $('#cke_'+idname).removeClass('form-control is-invalid');
      $(element).val(editor.getData());  
    }  
    return $(element).val().length > 0;  
  }, "This field is required");

  $.validator.addMethod('youtubeUrl', function(value, element) {
    return this.optional(element) || /^(https?:\/\/)?(www\.)?(youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})$/.test(value);
  }, 'Please enter a valid YouTube URL.');

  $.validator.addMethod("maxSelect", function(value, element, param) {
    if ($(element).val() && $(element).val().length > param) {
      return false;
    }
    return true;
  }, "You can select only up to {0} examiners.");

  $(document).on('change', 'select#academic_group_id', function() {
    $("#exporttemplate").addClass('disablehref');
    var levelSelector = $('select#academic_struct_id');
    var id =$(this).val();
    if(id) 
    {
      var ajaxUrl = APP_ROUTES.accountLevel.replace("id", id);
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success:function(data){
          var html = "<option value=''>Select a level</option>";
          $.each(data, function(index, itemData) {
            html+= "<option value='"+itemData.academic_struct_id+"'>"+itemData.struct_name+"</option>"
          })
          levelSelector.html(html);
        }
      });
      $("#exporttemplate").removeClass('disablehref');
    }
    else
    {
      $("#exporttemplate").addClass('disablehref');
      levelSelector.empty();
    }
  })


  $(document).on('change', 'select#examination_schedule_id', function() {
    var ScheduleDtlsSelector = $('select#examination_schedule_details_id');
    var id =$(this).val();
    if(id) 
    {
      var ajaxUrl = APP_URL+"/get-schedule-details-course-by-schedule/"+id;
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success:function(data){

          console.log(data);
          var html = "<option value=''>Select a Schedule details</option>";
          $.each(data, function(index, itemData) {
            html+= "<option value='"+itemData.examination_schedule_details_id+"'>"+itemData.title+"</option>"
          })
          ScheduleDtlsSelector.html(html);
        }
      });
    }
    else
    {
      ScheduleDtlsSelector.empty();
    }
  })

  
  $(document).on('change', 'select#academic_struct_id', function() {
    var nextElement = $('select#'+$(this).data('next-id')),
        nextElementId = $(this).data('next-value'),
        ajaxUrl = $(this).data('next-url');
    if(nextElement.length>0 && $(this).val()) 
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: {structId: $(this).val()},
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && id==nextElementId) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
          })
          nextElement.html(html);
          nextElement.change();
        }
      });
    }
    else
    {
      nextElement.empty();
    }
  })

  /*
  $(document).on('change', 'select.filter_data', function() {
    var data = {};
    console.log($(this).data('next-value'));
    var nextElement = $('select#'+$(this).data('next-id')),
        nextElementId = $(this).attr('data-next-value'),
        ajaxUrl = $(this).data('next-url');
        if($(this).attr('data-id')) {
          data[$(this).attr('data-id')] = $(this).val();
        } else {
          data[$(this).attr('id')] = $(this).val();
        }
    if(nextElement.length>0 && $(this).val()) 
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: data,
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && id==nextElementId) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
          })
          nextElement.html(html);
          nextElement.change();
        }
      });
    }
    else
    {
      nextElement.empty();
      nextElement.val('').change();
    }
  })

  $(document).on('change', 'select.filter_multi', function() {
    var nextElement = $('select#'+$(this).data('next-id')),
        nextElementId = $(this).data('next-value'),
        ajaxUrl = $(this).data('next-url');

    var successNextElement = $('select#'+$(this).data('success-next-id')),
        successNextElementId = $(this).data('success-next-value'),
        successAjaxUrl = $(this).data('success-next-url');

    if(nextElement.length>0 && $(this).val()) 
    {
      var data = {};
      $('.filter_multi').each(function() {
        if($(this).attr('data-id')) {
          data[$(this).attr('data-id')] = $(this).val();
        } else {
          data[$(this).attr('id')] = $(this).val();
        }
      })
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: data,
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && id==nextElementId) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
          })
          nextElement.html(html);
          nextElement.change();
          if(successNextElement.length>0) 
          {
            var data = {};
            $('.filter_multi').each(function() {
              if($(this).attr('data-id')) {
                data[$(this).attr('data-id')] = $(this).val();
              } else {
                data[$(this).attr('id')] = $(this).val();
              }
            })
            $.ajax({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              url: successAjaxUrl,
              dataType: "json",
              data: data,
              success:function(data){
                var html = "<option value=''>Select</option>";
                $.each(data, function(id, value) {
                  html+= "<option value='"+id+"'"
                  if(successNextElementId && id==successNextElementId) {
                    html+= " selected"
                  }
                  html+= ">"+value+"</option>"
                })
                successNextElement.html(html);
                successNextElement.change();
              }
            });
          }
          else
          {
            successNextElement.empty();
          }
        }
      });
    }
    else
    {
      nextElement.empty();
    }
  })
  */

  $(document).on('change', 'select.country-state-city', function() {
    var nextElement = $('select#'+$(this).data('next-id')),
        ajaxUrl = $(this).data('next-url');
    if($(this).val())
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",
        url: ajaxUrl,
        data: {catId: $(this).val()},
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'>"+value+"</option>"
          })
          nextElement.html(html);
        }
      });
    } 
    else 
    {
      nextElement.empty();
    }
  });

  $(document).on('change', '.copy-next', function(e) {
    var thisObj = $(this);
    var copyNext = $(this).data('next-value-id');
    $(copyNext).attr('data-next-value',thisObj.val());
  })

  $(document).on('change', '#copy_element', function(e) {
    if(e.target.checked && $('.copy-same').length>0)
    {
      var time = 0;
      $('.copy-same').each(function(t) {
        var thisObj = $(this);
        var copyTo = $(this).data('copy-id');
        if(thisObj.is('textarea') || thisObj.is('input:text')) {
          $(copyTo).val(thisObj.val());
        }
        else if(thisObj.is('select')) {
          setTimeout( function(){ $(copyTo).val(thisObj.val()).change() }, time)
          time += 1000;
        }
      })
    }
  })

  $('body').on('click', function (e) {
    if($("[data-bs-toggle='popover']").length>0) {
      $("[data-bs-toggle='popover']").popover('hide');
    }
  });
  $(document).on('shown.bs.modal','#backDropModal', function () {
    $(this).find('.modal-footer').removeClass('d-none');
  })

  $(document).on('hide.bs.modal','#backDropModal', function () {
    loadSelect2();
  });


  $('#export-form').validate({
    submitHandler: function(form){
      $('.modal[data-id="exportModal"]').modal('hide');
      return true;
    }
  })
})();

// ! Removed following code if you do't wish to use jQuery. Remember that navbar search functionality will stop working on removal.
if (typeof $ !== 'undefined') {
  $(function () {
    // ! TODO: Required to load after DOM is ready, did this now with jQuery ready.
    window.Helpers.initSidebarToggle();
    // Toggle Universal Sidebar

    // Navbar Search with autosuggest (typeahead)
    // ? You can remove the following JS if you don't want to use search functionality.
    //----------------------------------------------------------------------------------

    var searchToggler = $('.search-toggler'),
      searchInputWrapper = $('.search-input-wrapper'),
      searchInput = $('.search-input'),
      contentBackdrop = $('.content-backdrop');

    // Open search input on click of search icon
    if (searchToggler.length) {
      searchToggler.on('click', function () {
        if (searchInputWrapper.length) {
          searchInputWrapper.toggleClass('d-none');
          searchInput.focus();
        }
      });
    }
    // Open search on 'CTRL+/'
    $(document).on('keydown', function (event) {
      let ctrlKey = event.ctrlKey,
        slashKey = event.which === 191;

      if (ctrlKey && slashKey) {
        if (searchInputWrapper.length) {
          searchInputWrapper.toggleClass('d-none');
          searchInput.focus();
        }
      }
    });
    // Note: Following code is required to update container class of typeahead dropdown width on focus of search input. setTimeout is required to allow time to initiate Typeahead UI.
    setTimeout(function () {
      var twitterTypeahead = $('.twitter-typeahead');
      searchInput.on('focus', function () {
        if (searchInputWrapper.hasClass('container-xxl')) {
          searchInputWrapper.find(twitterTypeahead).addClass('container-xxl');
          twitterTypeahead.removeClass('container-fluid');
        } else if (searchInputWrapper.hasClass('container-fluid')) {
          searchInputWrapper.find(twitterTypeahead).addClass('container-fluid');
          twitterTypeahead.removeClass('container-xxl');
        }
      });
    }, 10);

    if (searchInput.length) {
      // Filter config
      var filterConfig = function (data) {
        return function findMatches(q, cb) {
          let matches = [];
          data.forEach(function (i) {
            if (i.name.toLowerCase().startsWith(q.toLowerCase())) {
              matches.push(i);
            } else if (i.name.toLowerCase().includes(q.toLowerCase())) {
              matches.push(i);
            }
          });
          matches.sort((a, b) => (b.name < a.name ? 1 : -1));
          cb(matches);
        };
      };
    
      // Init typeahead on searchInput
      searchInput.each(function () {
        var $this = $(this);
        var modulesData, coursesData, usersData;
    
        $this.typeahead(
          {
            hint: false,
            classNames: {
              menu: 'tt-menu navbar-search-suggestion',
              cursor: 'active',
              suggestion: 'suggestion d-flex justify-content-between px-3 py-2 w-100'
            }
          },
          {
            name: 'modules',
            display: 'name',
            limit: 5,
            source: function (query, syncResults) {
              if (modulesData) {
                filterConfig(modulesData)(query, syncResults);
              }
            },
            templates: {
              header: '<h6 class="suggestions-header text-primary mb-0 mx-3 mt-3 pb-2">Modules</h6>',
              suggestion: function ({ url, icon, name }) {
                return `<a href="${url}"><div><i class="ti ${icon} me-2"></i><span class="align-middle">${name}</span></div></a>`;
              },
              notFound: '<div class="not-found px-3 py-2"><h6 class="suggestions-header text-primary mb-2">Modules</h6><p class="py-2 mb-0"><i class="ti ti-alert-circle ti-xs me-2"></i> No Results Found</p></div>'
            }
          },
          {
            name: 'courses',
            display: 'name',
            limit: 5,
            source: function (query, syncResults) {
              if (coursesData) {
                filterConfig(coursesData)(query, syncResults);
              }
            },
            templates: {
              header: '<h6 class="suggestions-header text-primary mb-0 mx-3 mt-3 pb-2">Courses</h6>',
              suggestion: function ({ url, name, subtitle, src }) {
                return (
                  '<a href="'+url+'">' +
                  '<div class="d-flex align-items-center">' +
                  '<img class="rounded-circle me-3" src="' +
                  src +
                  '" alt="' +
                  name +
                  '" height="34" width="34">' +
                  '<div class="user-info">' +
                  '<h6 class="mb-0">' +
                  name +
                  '</h6>' +
                  '<small class="text-muted">' +
                  subtitle +
                  '</small>' +
                  '</div>' +
                  '</div>' +
                  '</a>'
                );
              },
              notFound:
                '<div class="not-found px-3 py-2">' +
                '<h6 class="suggestions-header text-primary mb-2">Courses</h6>' +
                '<p class="py-2 mb-0"><i class="ti ti-alert-circle ti-xs me-2"></i> No Results Found</p>' +
                '</div>'
            }
          },
          {
            name: 'users',
            display: 'name',
            limit: 5,
            source: function (query, syncResults) {
              if (usersData) {
                filterConfig(usersData)(query, syncResults);
              }
            },
            templates: {
              header: '<h6 class="suggestions-header text-primary mb-0 mx-3 mt-3 pb-2">Users</h6>',
              suggestion: function ({ url, name, subtitle, src }) {
                return (
                  '<a href="'+url+'">' +
                  '<div class="d-flex align-items-center">' +
                  '<img class="rounded-circle me-3" src="' +
                  src +
                  '" alt="' +
                  name +
                  '" height="34" width="34">' +
                  '<div class="user-info">' +
                  '<h6 class="mb-0">' +
                  name +
                  '</h6>' +
                  '<small class="text-muted">' +
                  subtitle +
                  '</small>' +
                  '</div>' +
                  '</div>' +
                  '</a>'
                );
              },
              notFound:
                '<div class="not-found px-3 py-2">' +
                '<h6 class="suggestions-header text-primary mb-2">Users</h6>' +
                '<p class="py-2 mb-0"><i class="ti ti-alert-circle ti-xs me-2"></i> No Results Found</p>' +
                '</div>'
            }
          },
        )
    
        // On typeahead result render
        .bind('typeahead:render', function () {
          contentBackdrop.addClass('show').removeClass('fade');
        })
        .bind('typeahead:select', function (ev, suggestion) {
          if (suggestion.url) {
            window.location = suggestion.url;
          }
        })
        .bind('typeahead:close', function () {
          searchInput.val('');
          $this.typeahead('val', '');
          searchInputWrapper.addClass('d-none');
          contentBackdrop.addClass('fade').removeClass('show');
        });
    
        // On searchInput keyup, perform AJAX call and filter results
        searchInput.on('keyup', function () {
          const query = $this.val();
          if (query.length) {
            $.ajax({
              url: APP_URL + '/search-global',
              dataType: 'json',
              data:{query:query},
              success: function (data) {
                modulesData = data.modules;
                coursesData = data.courses;
                usersData = data.users;
                // Trigger filtering for typeahead
                filterConfig(modulesData)(query, function (matches) {
                  $this.typeahead('dataset', 'modules').setVal(matches);
                });
                // Repeat for courses and users...
              },
              error: function () {
                // Handle errors
                console.error('Search API call failed');
              }
            });
          } else {
            contentBackdrop.addClass('fade').removeClass('show');
          }
        });
    
        // Init PerfectScrollbar in search result
        var psSearch = new PerfectScrollbar($('.navbar-search-suggestion')[0], {
          wheelPropagation: false,
          suppressScrollX: true
        });
    
        searchInput.on('keyup', function () {
          psSearch.update();
        });
      });
    }
    
  });
}

function initCkeditor(editor,height)
{
  CKEDITOR.replace(editor, {
    extraPlugins: 'font,mathjax,justify,ckeditor_wiris',
    filebrowserBrowseUrl: "/image-uploader",
    filebrowserUploadMethod: 'form',
    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML&locale=en',
    height: (typeof(height) != "undefined" && height !== null) ? height : 150,
    toolbarGroups: [
      { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
      { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
      { name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ] },
      { name: 'forms' },
      { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
      { name: 'paragraph', groups: [ 'list', 'indent', 'Outdent', 'blocks', 'align'] },
      { name: 'links' },
      { name: 'insert' },
      '/',
      { name: 'styles' },
      { name: 'colors' },
      { name: 'tools' },
      { name: 'others' },
    ],
    removeButtons: '',
    removeDialogTabs: 'image:Link;image:advanced',
    allowedContent:true,
    image_previewText:CKEDITOR.tools.repeat(' ',1),
    // on :
    // {
    //     instanceReady : function( ev )
    //     {
    //         this.focus();
    //     }
    // }
  });
  CKEDITOR.config.coreStyles_subscript = {
    element: 'sub',
    attributes: { 'class': 'Subscript' },
    overrides: 'sub'
  };

  CKEDITOR.config.coreStyles_superscript = {
      element: 'sup',
      attributes: { 'class': 'Superscript' },
      overrides: 'sup'
  };
  if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
    document.getElementById('ie8-warning').className = 'tip alert';
  }
}

function loadDT(table_id, config)
{
  if ($.fn.DataTable.isDataTable(table_id)) {
    $(table_id).DataTable().destroy();
  }
  if(typeof config.data === "undefined") config.data = {datatable:true};
  if(typeof config.select === "undefined") config.select = [];
  if(typeof config.searching === "undefined") config.searching = true;
  if(typeof config.info === "undefined") config.info = true;
  if(typeof config.paging === "undefined") config.paging = true;
  if(typeof config.lengthChange === "undefined") config.lengthChange = true;
  if(typeof config.ordering === "undefined") config.ordering = true;
  if(typeof config.processing === "undefined") config.processing = true;
  if(typeof config.rowCallback === "undefined") config.rowCallback = null;
  dtTable = $(table_id).dataTable({
    ajax: {
      url: config.url,
      cache: false,
      data: function(d) {
        return $.extend({}, d, config.data); // merge DT params + your extra data
      },
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
      }
    },
    lengthMenu: [10, 20, 25, 50, 100],
    pageLength: config.pageLength,
    processing    : config.processing,
    serverSide    : true,
    //stateSave     : true,
    scrollX       : true,
    scrollY       : false,
    paging        : config.paging,
    lengthChange  : config.lengthChange,
    searchDelay   : 100,
    searching     : false,        
    order         : config.order,
    language      : config.language,
    columns       : config.columns,
    columnDefs    : config.columnDefs,
    select        : config.select,
    info          : config.info,
    ordering      : config.ordering,
    bDestroy      : true,
    rowCallback   : config.rowCallback,
    initComplete  : function() {
      $(table_id).parents('.dataTables_wrapper').find('input[type="search"]').css({'display' : 'inline-block', 'font-size' : '0.9375rem' });
      var $sb =  $(table_id).parents('.dataTables_wrapper').find("input[type='search']");
      // remove current handler
      $sb.off();
      // Add key hander
      $sb.on("keypress", function (evtObj) {
          if (evtObj.keyCode == 13) {
              $(table_id).DataTable().search($sb.val()).draw();
          }
      });
      // add button and button handler
      var btn = $("<button type='button' class='btn btn-label-primary btn-icon waves-effect waves-light ms-2'><i class='ti ti-search'></i></button>");
      $sb.next(btn).remove();
      $sb.after(btn);
      btn.on("click", function (evtObj) {
        $(table_id).DataTable().search($sb.val()).draw();
      });
      loadDTSelect2(table_id);
      document.getElementById("arivooLoader").style.display = "none";
    },
    fnDrawCallback: function (settings) {
      // $('.dataTables_filter input').attr('maxlength', 15);
      if($(table_id).find('.dataTables_empty').length==0) {
        $(".create-button").removeClass('d-none')
      } else {
        if($('.form-open').length>1) {
          $(".create-button").addClass('d-none')
        }
      }
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
      loadDTSelect2(table_id);
    },
  });
}

function loadStaticDT(table_id, config)
{
  if ($.fn.DataTable.isDataTable(table_id)) {
    $(table_id).DataTable().destroy();
  }
  if(typeof config.select === "undefined") config.select = [];
  if(typeof config.searching === "undefined") config.searching = false;
  if(typeof config.info === "undefined") config.info = true;
  if(typeof config.paging === "undefined") config.paging = true;
  if(typeof config.lengthChange === "undefined") config.lengthChange = true;
  if(typeof config.scrollY === "undefined") config.scrollY = false;
  
  dtTable = $(table_id).dataTable({
    scrollX       : true,
    scrollY       : config.scrollY,
    paging        : config.paging,
    lengthChange  : config.lengthChange,
    searchDelay   : 100,
    searching     : config.searching,        
    order         : config.order,
    language      : config.language,
    columnDefs    : config.columnDefs,
    select        : config.select,
    info          : config.info,
    bDestroy      : true,
    fnDrawCallback: function (settings) {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    },
  });
}

function loadTooltip(){
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
  });
}

function loadDatePicker()
{
  var datePicker = $('.datepicker');
  var datePickerDisableFuture = $('.datepicker-disable-future');
  var datePickerDisablePast = $('.datepicker-disable-past');
  var datePickerEnableRange = $('.datepicker-enable-range');

  if(datePicker.length>0)
  {
    datePicker.each(function() {
      var datePickerObj = $(this);
      $(this).flatpickr({
        monthSelectorType: 'static',
        dateFormat: 'd-m-Y',
        wrap: true,
        onChange: function(selectedDates, dateStr, instance){
          if(datePickerObj.hasClass('has-end-datepicker'))
          {
            loadDatePickerEnd(dateStr,datePickerObj.data('enddatepicker'));
          }
          if (dateStr) instance.close();
        }
      });
    })
  }

  if(datePickerDisableFuture.length>0)
  {
    datePickerDisableFuture.each(function() {
      var datePickerObj = $(this);
      $(this).flatpickr({
        monthSelectorType: 'static',
        dateFormat: 'd-m-Y',
        maxDate: new Date(),
        wrap: true,
        enable: [
          {
            from: "01-01-1940",
            to: "today" // 7 days from now
          }
        ],
        onChange: function(selectedDates, dateStr, instance){
          if(datePickerObj.hasClass('has-end-datepicker'))
          {
            loadDatePickerEnd(dateStr,datePickerObj.data('enddatepicker'));
          }
          if (dateStr) instance.close();
        }
      });
    })
  }

  if(datePickerDisablePast.length>0)
  {
    datePickerDisablePast.each(function() {
      var datePickerObj = $(this);
      $(this).flatpickr({
        monthSelectorType: 'static',
        dateFormat: 'd-m-Y',
        //maxDate: new Date(),
        minDate: new Date(),
        wrap: true,
        onChange: function(selectedDates, dateStr, instance){
          if(datePickerObj.hasClass('has-end-datepicker'))
          {
            loadDatePickerEnd(dateStr,datePickerObj.data('enddatepicker'));
          }
          if (dateStr) instance.close();
        }
      });
    })
  }

  if(datePickerEnableRange.length>0)
  {
    datePickerEnableRange.each(function() {
      var from_date = $(this).data('from-date');
      var to_date = $(this).data('to-date');
      console.log(from_date,to_date);
      $(this).flatpickr({
        monthSelectorType: 'static',
        dateFormat: 'd-m-Y',
        wrap: true,
        enable: [
          {
            from: from_date,
            to: to_date
          }
        ],
      });
    })
  }
}

function customRange(input) {
  jQuery(input).addClass('daterangepickr');
  var min = new Date(), // Minimum date is today
      dateMin = min,
      dateMax = null,
      dayRange = 7; // Set this to the range of days you want to restrict to

      dateMax = new Date(dateMin.getFullYear() + 1, dateMin.getMonth(), dateMin.getDate()); //Set this to your absolute maximum date
      if ($("#booking-start").datepicker("getDate") != null) {
          dateMin = $("#booking-start").datepicker("getDate");
          var rangeMax = new Date(dateMin.getFullYear(), dateMin.getMonth(), dateMin.getDate() + dayRange);
          if (rangeMax < dateMax) {
              dateMax = rangeMax; 
          }
      }
  
  return {minDate: dateMin, maxDate: dateMax};     
}

function loadDatePickerEnd(startDate,enddatepicker)
{
  $(enddatepicker).find('input[type="text"]').val('');
  $(enddatepicker).flatpickr({
    monthSelectorType: 'static',
    dateFormat: 'd-m-Y',
    wrap: true,
    enable: [
      {
        //from: startDate,
        from: startDate,
        to: "01-01-2070" // 7 days from now
      }
    ],
    onChange: function(selectedDates, dateStr, instance){
      if($(enddatepicker).hasClass('has-end-datepicker'))
      {
        loadDatePickerEnd(dateStr,$(enddatepicker).data('enddatepicker'));
      }
      if (dateStr) instance.close();
    }
  });
}

function loadDateTimePicker()
{
  var dateTimePicker = $('.datetimepicker');
  var dateTimePickerDisableFuture = $('.datetimepicker-disable-future');
  var dateTimePickerDisablePast = $('.datetimepicker-disable-past');

  if(dateTimePicker.length>0)
  {
    var dateTimePickerObj = $(this);
    dateTimePicker.each(function() {
      $(this).flatpickr({
        monthSelectorType: 'static',
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        wrap: true,
        onChange: function(selectedDates, dateStr, instance){
          if(dateTimePickerObj.hasClass('has-end-datetimepicker'))
          {
            loadDateTimePickerEnd(dateStr,dateTimePickerObj.data('enddatetimepicker'));
          }
        }
      });
    })
  }

  if(dateTimePickerDisableFuture.length>0)
  {
    dateTimePickerDisableFuture.each(function() {
      var dateTimePickerObj = $(this);
      $(this).flatpickr({
        monthSelectorType: 'static',
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        maxDate: new Date(),
        wrap: true,
        enable: [
          {
            from: "01-01-1980",
            to: "today" // 7 days from now
          }
        ],
        onChange: function(selectedDates, dateStr, instance){
          if(dateTimePickerObj.hasClass('has-end-datetimepicker'))
          {
            loadDateTimePickerEnd(dateStr,dateTimePickerObj.data('enddatetimepicker'));
          }
        }
      });
    })
  }

  if(dateTimePickerDisablePast.length>0)
  {
    dateTimePickerDisablePast.each(function() {
      var dateTimePickerObj = $(this);
      $(this).flatpickr({
        monthSelectorType: 'static',
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        //maxDate: new Date(),
        minDate: new Date(),
        wrap: true,
        onChange: function(selectedDates, dateStr, instance){
          if(dateTimePickerObj.hasClass('has-end-datetimepicker'))
          {
            loadDateTimePickerEnd(dateStr,dateTimePickerObj.data('enddatetimepicker'));
          }
        }
      });
    })
  }
}

function loadDateTimePickerEnd(startDateTimeStr, endDateTimePickerSelector) {
  const startDateTime = flatpickr.parseDate(startDateTimeStr, 'd-m-Y H:i');
  const startDateStr = flatpickr.formatDate(startDateTime, 'd-m-Y');
  $(endDateTimePickerSelector).find('input[type="text"]').val('');

  $(endDateTimePickerSelector).flatpickr({
    monthSelectorType: 'static',
    enableTime: true,
    dateFormat: 'd-m-Y H:i',
    wrap: true,
    minDate: startDateTime,
    onChange: function (selectedDates, dateStr, instance) {
      const selected = selectedDates[0];
      const selectedDateStr = flatpickr.formatDate(selected, 'd-m-Y');

      if (selectedDateStr === startDateStr) {
        // Same date — set minTime based on startDateTime
        instance.set('minTime', flatpickr.formatDate(startDateTime, 'H:i'));
      } else {
        // Different date — reset minTime
        instance.set('minTime', '00:00');
      }
    },
    onOpen: function (selectedDates, dateStr, instance) {
      const selected = selectedDates[0] || startDateTime;
      const selectedDateStr = flatpickr.formatDate(selected, 'd-m-Y');

      if (selectedDateStr === startDateStr) {
        instance.set('minTime', flatpickr.formatDate(startDateTime, 'H:i'));
      } else {
        instance.set('minTime', '00:00');
      }
    }
  });
}


// function loadDateTimePickerEnd(startDateTime,enddatetimepicker)
// {
//   $(enddatetimepicker).find('input[type="text"]').val('');
//   $(enddatetimepicker).flatpickr({
//     monthSelectorType: 'static',
//     enableTime: true,
//     dateFormat: 'd-m-Y H:i',
//     wrap: true,
//     enable: [
//       {
//         //from: startDate,
//         from: startDateTime,
//         to: "01-01-2070 11:59" // 7 days from now
//       }
//     ],
//   });
// }

function loadDateTimePickerDisablePreviousDay()
{
  var dateTimePicker = $('.datetimepickerDesablePreviousDay')
  if(dateTimePicker.length>0)
  {
    dateTimePicker.each(function() {
      $(this).flatpickr({
        monthSelectorType: 'static',
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        minDate: new Date(),

      });
    })
  }
}

function loadDateRangePicker()
{
  var dateRangePicker = $('.daterangepickr')
  if(dateRangePicker.length>0)
  {
    dateRangePicker.each(function() {
      $(this).daterangepicker({
        opens: isRtl ? 'left' : 'right',
        "dateLimit": {
          "day": 30
        },
        locale: {
          format: 'DD-M-YYYY',
        },
        startDate: moment().add(-7, 'day'),
        ranges: {
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 14 Days': [moment().subtract(13, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
      }).on('change', function(ev) {
        $('.card-daterangepickr').block({
          message: '<div class="spinner-border text-white" role="status"></div>',
          timeout: 1000,
          css: {
            backgroundColor: 'transparent',
            border: '0'
          },
          overlayCSS: {
            opacity: 0.5
          }
        });
      });
    })
  }
}

function loadTimePicker()
{
  var timepicker = $('.timepicker')
  if(timepicker.length>0)
  {
    timepicker.each(function() {
      $(this).flatpickr({
        enableTime: true,
        noCalendar: true,
        orientation: isRtl ? 'r' : 'l',
        dateFormat: "h:i K",
      });
    })
  }
}

function loadTimePicker24format() //instructed by Avik da
{
  var timepicker = $('.timepicker-24')
  if(timepicker.length>0)
  {
    timepicker.each(function() {
      $(this).flatpickr({
        enableTime: true,
        noCalendar: true,
        time_24hr: true,     // ENABLE 24-HOUR FORMAT
        dateFormat: "H:i",   // 24-HOUR FORMAT
        orientation: isRtl ? 'r' : 'l'
      });
    })
  }
}

function loadSelect2()
{
  if($(".select2").length>0)
  {
    $(".select2").select2({
      placeholder: function(){
        $(this).data('placeholder');
      }
    });
  }
  
}

function loadModalSelect2()
{
  $(".select2").select2({
    dropdownParent: $('#backDropModal'),
    placeholder: function(){
      $(this).data('placeholder');
    }
  });
}

function loadDTSelect2(table_id)
{
  if ($(".select2DT").length > 0) {
    $(".select2DT").each(function () {
      $(this).select2({
        width: "100%",
        dropdownParent: $(table_id).closest('.dataTables_wrapper'),
        placeholder: $(this).data("placeholder") || ""
      });
    });
  }

  // optional: prevent accidental horizontal scroll globally
  document.body.style.overflowX = "hidden";
}

function loadPlayer()
{
  var audioPlayer = $('#plyr-audio-player')
  if(audioPlayer.length>0) {
    const audioPlayer = new Plyr('#plyr-audio-player');
  }
} 

function loadPophover()
{
  // const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
  // const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
  //   return new bootstrap.Popover(popoverTriggerEl);
  // });
  $('[data-bs-toggle="popover"]').popover({ 
    trigger: "hover",
    html:true
  });
}

function ajaxError(msg) {
  if(typeof msg == 'object') 
  {
    var html = '<div>';
    $.each( msg, function( key, value ) {
      html += '<p class="text-danger">'+value+'</p>';
    });
    html += '</div>';
    return html;
  }
  else if(typeof msg == 'string')
  {
    return msg;
  }
}

function convertTo24Hour(timeStr) {
  // Convert "08:00 PM" -> "20:00"
  const [time, modifier] = timeStr.split(" ");
  let [hours, minutes] = time.split(":");
  if (hours === "12") hours = "00";
  if (modifier === "PM") hours = parseInt(hours, 10) + 12;
  return `${String(hours).padStart(2, "0")}:${minutes}`;
}

function formatAMPM(date) {
  let hours = date.getHours();
  let minutes = date.getMinutes();
  const ampm = hours >= 12 ? "PM" : "AM";
  hours = hours % 12;
  hours = hours ? hours : 12; // the hour '0' should be '12'
  hours = hours < 10 ? "0" + hours : hours;
  minutes = minutes < 10 ? "0" + minutes : minutes;
  return hours + ":" + minutes + " " + ampm;
}


let currentCropper = null;
let currentInput = null;
let currentWrapper = null;
let cropWidth = 300;
let cropHeight = 300;
const originalImages = new Map();

$(document).on('change', function(e) {
    const wrapper = $(e.target).closest('.button-wrapper');
    const inputClass = wrapper.data('input-class');
    
    if (inputClass && $(e.target).hasClass(inputClass)) {
        handleFileUpload(e);
    }
});

function handleFileUpload(e) {
    const file = e.target.files[0];
    if (!file) return;

    const $input = $(e.target);
    
    const allowedTypes = $input.attr('accept').split(',').map(type => type.trim());
    const fileType = file.type;
    
    let isValidType = false;
    for (let type of allowedTypes) {
        if (fileType.match(type.replace('*', '.*'))) {
            isValidType = true;
            break;
        }
    }

    if (!isValidType) {
        alert('Please select a valid file type.');
        $input.val('');
        return;
    }

    currentInput = $input;
    currentWrapper = $input.closest('.button-wrapper');
    
    const heightData = currentWrapper.data('height');
    const widthData = currentWrapper.data('width');

    cropHeight = heightData ? parseInt(heightData.toString().replace('px', '')) : 300;
    cropWidth = widthData ? parseInt(widthData.toString().replace('px', '')) : 300;

    const reader = new FileReader();
    reader.onload = function(event) {
        createCropperModal();
        showCropperModal(event.target.result);
    };
    reader.readAsDataURL(file);
}

$('.button-wrapper').each(function() {
    const wrapper = $(this);
    const inputId = wrapper.find('input[type="file"]').attr('id');
    const targetImage = findTargetImage(inputId, wrapper);
    
    if (targetImage && targetImage.length > 0) {
        originalImages.set(inputId, targetImage.attr('src'));
    }
});


$(document).on('click', function(e) {
    const wrapper = $(e.target).closest('.button-wrapper');
    const resetClass = wrapper.data('reset-class');
    
    if (resetClass) {
        const clickedElement = $(e.target);
        const isResetButton = clickedElement.hasClass(resetClass) || 
                             clickedElement.closest('.' + resetClass).length > 0;
        
        if (isResetButton) {
            e.preventDefault();
            e.stopPropagation();
            handleImageReset(wrapper);
        }
    }
});

function handleImageReset(wrapper) {
    const inputId = wrapper.find('input[type="file"]').attr('id');
    const fileInput = wrapper.find('input[type="file"]');
    const targetImage = findTargetImage(inputId, wrapper);
    const resetButton = wrapper.find(`.${wrapper.data('reset-class')}`);
    
    if (targetImage && targetImage.length > 0) {
        fileInput.val('');
        
        const originalSrc = originalImages.get(inputId);
        if (originalSrc) {
            targetImage.attr('src', originalSrc);
        }
        
        resetButton.addClass('d-none');
    }
}

function createCropperModal() {
    $('#imageCropModal').remove();
    
    const modalHTML = `
        <div class="modal fade" id="imageCropModal" tabindex="-1" aria-labelledby="imageCropModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageCropModalLabel">Crop Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div id="cropperContainer" style="max-height: 500px; overflow: hidden;">
                                    <img id="cropperImage" style="max-width: 100%; height: auto;">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Crop Settings</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Width</label>
                                            <input type="number" id="cropWidthDisplay" class="form-control" readonly>
                                            <small class="text-muted">px (Fixed)</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Height</label>
                                            <input type="number" id="cropHeightDisplay" class="form-control" readonly>
                                            <small class="text-muted">px (Fixed)</small>
                                        </div>
                                        <div class="alert alert-info">
                                            <small id="cropInfo">Use zoom controls to fit image within the fixed crop area</small>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="zoomIn">
                                                <i class="ti ti-zoom-in"></i> Zoom In
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="zoomOut">
                                                <i class="ti ti-zoom-out"></i> Zoom Out
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="applyCropBtn">
                            <i class="ti ti-check"></i> Apply Crop
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modalHTML);
    bindCropperModalEvents();
}

function bindCropperModalEvents() {
    $('#zoomIn').on('click', function() {
        if (currentCropper) {
            currentCropper.zoom(0.1);
        }
    });

    $('#zoomOut').on('click', function() {
        if (currentCropper) {
            currentCropper.zoom(-0.1);
        }
    });

    $('#applyCropBtn').on('click', function() {
        if (currentCropper) {
            applyCrop();
        }
    });
}

function showCropperModal(imageSrc) {
    $('#cropperImage').attr('src', imageSrc);
    
    $('#cropWidthDisplay').val(cropWidth);
    $('#cropHeightDisplay').val(cropHeight);
    
    const modal = new bootstrap.Modal(document.getElementById('imageCropModal'));
    modal.show();

    $('#imageCropModal').on('shown.bs.modal', function() {
        const image = document.getElementById('cropperImage');
        
        if (currentCropper) {
            currentCropper.destroy();
        }

        currentCropper = new Cropper(image, {
            aspectRatio: cropWidth / cropHeight,
            viewMode: 1,
            dragMode: 'move',
            background: false,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: false,  
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
            minCropBoxWidth: cropWidth,
            minCropBoxHeight: cropHeight,
            data: {
                width: cropWidth,
                height: cropHeight
            }
        });
    });

    $('#imageCropModal').on('hidden.bs.modal', function() {
        if (currentCropper) {
            currentCropper.destroy();
            currentCropper = null;
        }
        $(this).remove();
    });
}

function applyCrop() {
    if (!currentCropper) return;

    const canvas = currentCropper.getCroppedCanvas({
        width: cropWidth,
        height: cropHeight,
        minWidth: cropWidth,
        minHeight: cropHeight,
        maxWidth: cropWidth,
        maxHeight: cropHeight,
        imageSmoothingEnabled: true,
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob(function(blob) {
        const url = URL.createObjectURL(blob);
        updateImagePreview(url);
        
        const fileName = 'cropped_image_' + Date.now() + '.png';
        const croppedFile = new File([blob], fileName, { type: 'image/png' });
        
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(croppedFile);
        currentInput[0].files = dataTransfer.files;
        
        $('#imageCropModal').modal('hide');
    }, 'image/png', 0.9);
}

function findTargetImage(inputId, wrapper) {
    const possibleSelectors = [
        `#uploaded${inputId.charAt(0).toUpperCase() + inputId.slice(1)}Avatar`,
        '#uploadedAvatar',
        `.uploaded-image-${inputId}`,
        `[data-upload-target="${inputId}"]`
    ];

    let targetImage = null;
    for (let selector of possibleSelectors) {
        targetImage = $(selector);
        if (targetImage.length > 0) break;
    }

    if (!targetImage || targetImage.length === 0) {
        targetImage = wrapper.closest('.d-flex').find('img').first();
    }

    return targetImage;
}

function updateImagePreview(imageSrc) {
    if (!currentInput) return;

    const inputId = currentInput.attr('id');
    const targetImage = findTargetImage(inputId, currentWrapper);

    if (targetImage && targetImage.length > 0) {
        targetImage.attr('src', imageSrc);
        
        const styles = {
            width: cropWidth + 'px',
            height: cropHeight + 'px'
        };
        targetImage.css(styles);
        
        const resetClass = currentWrapper.data('reset-class');
        const resetButton = currentWrapper.find(`.${resetClass}`);
        resetButton.removeClass('d-none');
    }
}

