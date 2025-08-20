$(document).ready(() => {
    const nav_bar = $('.nav-bar'),
        header = $('.header-area'),
        toggle_menu = $("#menu");
    toggle_menu.click(function (e) { 
        nav_bar.toggleClass('nav-toggle');        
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
})