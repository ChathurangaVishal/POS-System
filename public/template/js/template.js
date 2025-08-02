(function($) {
  'use strict';
  $(function() {
    var body = $('body');
    var contentWrapper = $('.content-wrapper');
    var scroller = $('.container-scroller');
    var footer = $('.footer');
    var sidebar = $('.sidebar');

    //Add active class to nav-link based on url dynamically
    //Active class can be hard coded directly in html file also as required

    function addActiveClass(element) {
      if (current === "") {
        //for root url
        if (element.attr('href').indexOf("index.html") !== -1) {
          element.parents('.nav-item').last().addClass('active');
          if (element.parents('.sub-menu').length) {
            element.closest('.collapse').addClass('show');
            element.addClass('active');
          }
        }
      } else {
        //for other url
        if (element.attr('href').indexOf(current) !== -1) {
          element.parents('.nav-item').last().addClass('active');
          if (element.parents('.sub-menu').length) {
            element.closest('.collapse').addClass('show');
            element.addClass('active');
          }
          if (element.parents('.submenu-item').length) {
            element.addClass('active');
          }
        }
      }
    }

    var current = location.pathname.split("/").slice(-1)[0].replace(/^\/|\/$/g, '');
    $('.nav li a', sidebar).each(function() {
      var $this = $(this);
      addActiveClass($this);
    })

    $('.horizontal-menu .nav li a').each(function() {
      var $this = $(this);
      addActiveClass($this);
    })

    //Close other submenu in sidebar on opening any

    sidebar.on('show.bs.collapse', '.collapse', function() {
      sidebar.find('.collapse.show').collapse('hide');
    });


    //Change sidebar and content-wrapper height
    applyStyles();

    function applyStyles() {
      //Applying perfect scrollbar
      if (!body.hasClass("rtl")) {
        if ($('.settings-panel .tab-content .tab-pane.scroll-wrapper').length) {
          const settingsPanelScroll = new PerfectScrollbar('.settings-panel .tab-content .tab-pane.scroll-wrapper');
        }
        if ($('.chats').length) {
          const chatsScroll = new PerfectScrollbar('.chats');
        }
        if (body.hasClass("sidebar-fixed")) {
          if($('#sidebar').length) {
            var fixedSidebarScroll = new PerfectScrollbar('#sidebar .nav');
          }
        }
      }
    }

    $('[data-toggle="minimize"]').on("click", function() {
      if ((body.hasClass('sidebar-toggle-display')) || (body.hasClass('sidebar-absolute'))) {
        body.toggleClass('sidebar-hidden');
      } else {
        body.toggleClass('sidebar-icon-only');
      }
    });

    //checkbox and radios
    $(".form-check label,.form-radio label").append('<i class="input-helper"></i>');

    //Horizontal menu in mobile
    $('[data-toggle="horizontal-menu-toggle"]').on("click", function() {
      $(".horizontal-menu .bottom-navbar").toggleClass("header-toggled");
    });
    // Horizontal menu navigation in mobile menu on click
    var navItemClicked = $('.horizontal-menu .page-navigation >.nav-item');
    navItemClicked.on("click", function(event) {
      if(window.matchMedia('(max-width: 991px)').matches) {
        if(!($(this).hasClass('show-submenu'))) {
          navItemClicked.removeClass('show-submenu');
        }
        $(this).toggleClass('show-submenu');
      }
    })

    $(window).scroll(function() {
      if(window.matchMedia('(min-width: 992px)').matches) {
        var header = $('.horizontal-menu');
        if ($(window).scrollTop() >= 70) {
          $(header).addClass('fixed-on-scroll');
        } else {
          $(header).removeClass('fixed-on-scroll');
        }
      }
    });
  });

  // focus input when clicking on search icon
  $('#navbar-search-icon').click(function() {
    $("#navbar-search-input").focus();
  });

})(jQuery);




//############
// (function($) {
//   'use strict';

//   $(function() {
//     var body = $('body');
//     var contentWrapper = $('.content-wrapper');
//     var scroller = $('.container-scroller');
//     var footer = $('.footer');
//     var sidebar = $('.sidebar');

//     // Get the current URL path
//     var current = window.location.pathname;

//     // Add active class to nav-link based on current URL
//     function addActiveClass(element) {
//       var linkPath = element[0].pathname;

//       if (current === "/") {
//         if (linkPath.indexOf("index.html") !== -1) {
//           element.parents('.nav-item').last().addClass('active');
//           if (element.parents('.sub-menu').length) {
//             element.closest('.collapse').addClass('show');
//             element.addClass('active');
//           }
//         }
//       } else {
//         if (current.includes(linkPath)) {
//           element.parents('.nav-item').last().addClass('active');
//           if (element.parents('.sub-menu').length) {
//             element.closest('.collapse').addClass('show');
//             element.addClass('active');
//           }
//           if (element.parents('.submenu-item').length) {
//             element.addClass('active');
//           }
//         }
//       }
//     }

//     // Loop through all nav links and apply the active class
//     $('.nav li a', sidebar).each(function() {
//       addActiveClass($(this));
//     });

//     $('.horizontal-menu .nav li a').each(function() {
//       addActiveClass($(this));
//     });

//     // Close other sidebar submenus when one is opened
//     sidebar.on('show.bs.collapse', '.collapse', function() {
//       sidebar.find('.collapse.show').collapse('hide');
//     });

//     // Apply perfect scrollbar to designated elements
//     function applyStyles() {
//       if (!body.hasClass("rtl")) {
//         if ($('.settings-panel .tab-content .tab-pane.scroll-wrapper').length) {
//           new PerfectScrollbar('.settings-panel .tab-content .tab-pane.scroll-wrapper');
//         }
//         if ($('.chats').length) {
//           new PerfectScrollbar('.chats');
//         }
//         if (body.hasClass("sidebar-fixed") && $('#sidebar').length) {
//           new PerfectScrollbar('#sidebar .nav');
//         }
//       }
//     }

//     applyStyles();

//     // Toggle sidebar visibility
//     $('[data-toggle="minimize"]').on("click", function() {
//       if (body.hasClass('sidebar-toggle-display') || body.hasClass('sidebar-absolute')) {
//         body.toggleClass('sidebar-hidden');
//       } else {
//         body.toggleClass('sidebar-icon-only');
//       }
//     });

//     // Add input helper for checkboxes and radios
//     $(".form-check label,.form-radio label").append('<i class="input-helper"></i>');

//     // Toggle horizontal menu in mobile view
//     $('[data-toggle="horizontal-menu-toggle"]').on("click", function() {
//       $(".horizontal-menu .bottom-navbar").toggleClass("header-toggled");
//     });

//     // Handle horizontal menu submenu toggle on mobile
//     var navItemClicked = $('.horizontal-menu .page-navigation > .nav-item');
//     navItemClicked.on("click", function(event) {
//       if (window.matchMedia('(max-width: 991px)').matches) {
//         if (!$(this).hasClass('show-submenu')) {
//           navItemClicked.removeClass('show-submenu');
//         }
//         $(this).toggleClass('show-submenu');
//       }
//     });

//     // Fix menu bar on scroll (desktop only)
//     $(window).scroll(function() {
//       if (window.matchMedia('(min-width: 992px)').matches) {
//         var header = $('.horizontal-menu');
//         if ($(window).scrollTop() >= 70) {
//           $(header).addClass('fixed-on-scroll');
//         } else {
//           $(header).removeClass('fixed-on-scroll');
//         }
//       }
//     });
//   });

//   // Focus search input when icon is clicked
//   $('#navbar-search-icon').click(function() {
//     if ($("#navbar-search-input").length) {
//       $("#navbar-search-input").focus();
//     }
//   });

// })(jQuery);

