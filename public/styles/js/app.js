$(document).ready(() => {
    const nav_bar = $(".nav-bar"),
        header = $(".header-area"),
        toggle_menu = $("#menu");
    toggle_menu.click(function (e) {
        nav_bar.toggleClass("nav-toggle");
    });

    $(window).on("scroll", function () {
        nav_bar.removeClass("nav-toggle");
        if ($(window).scrollTop() > 30) {
            header.addClass("header-sticky");
            $(".back-to-top").fadeIn(200);
        } else {
            header.removeClass("header-sticky");
            $(".back-to-top").fadeOut(200);
        }
    });

    $(".back-to-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 800);
    });

    // ADMIN
    /* ========= Add Box Shadow in Header on Scroll ======== */
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 0) {
            $(".header").css(
                "box-shadow",
                "0px 0px 30px 0px rgba(200, 208, 216, 0.30)"
            );
        } else {
            $(".header").css("box-shadow", "none");
        }
    });

    /* ========= sidebar toggle ======== */
    const $sidebarNavWrapper = $(".sidebar-nav-wrapper");
    const $mainWrapper = $(".main-wrapper");
    const $menuToggleButton = $("#menu-toggle");
    const $menuToggleButtonIcon = $("#menu-toggle i");
    const $overlay = $(".overlay");

    $menuToggleButton.on("click", function () {
        $sidebarNavWrapper.toggleClass("active");
        
        $overlay.addClass("active");
        $mainWrapper.toggleClass("active");

        if ($(window).width() > 1200) {
            if ($menuToggleButtonIcon.hasClass("fa-chevron-left")) {
                $menuToggleButtonIcon
                    .removeClass("fa-chevron-left")
                    .addClass("fa-bars");
            } else {
                $menuToggleButtonIcon
                    .removeClass("fa-bars")
                    .addClass("fa-chevron-left");
            }
        } else {
            if ($menuToggleButtonIcon.hasClass("fa-chevron-left")) {
                $menuToggleButtonIcon
                    .removeClass("fa-chevron-left")
                    .addClass("fa-bars");
            }
        }
    });

    $overlay.on("click", function () {
        $sidebarNavWrapper.removeClass("active");
        $overlay.removeClass("active");
        $mainWrapper.removeClass("active");
    });

    // PROCESSING ON PASSWORD DISPLAY
    const eye_open = $(".view .fa-eye"),
        eye_slash = $(".view .fa-eye-slash"),
        mdp = $("#inputPassword");
    eye_slash.click(function () {
        eye_open.show();
        eye_slash.hide();
        mdp.attr("type", "text");
        $("#newPassword").attr("type", "text");
    });
    eye_open.click(function () {
        eye_slash.show();
        eye_open.hide();
        mdp.attr("type", "password");
        $("#newPassword").attr("type", "password");
    });

    $('#my_table').DataTable({
        responsive: true,
        select: true,
        language: {
            url: '/assets/datatables/fr.json'
        },
        // scrollY: 450,
        pageLength: 5,
        lengthMenu: [5, 10, 15, 25, 50, 75, 100, {label: 'Toutes les lignes', value: -1}],
        layout: {
            topStart: {
                search: {
                    placeholder: 'Recherchez ici',
                }
            },
            topEnd: {
                buttons: ['pageLength']
            },
            bottomEnd: {
                buttons: [
                    {
                        extend: "excel",
                        title: '',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: "pdf",
                        title: '',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: "print",
                        title: '',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    }
                ]
            },
            bottomStart: "paging",
        },
    });
});
