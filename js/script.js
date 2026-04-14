
$(function () {
    function end_loader() {
        $('.loader').fadeOut(800);
    }
    $(window).on('load', function () {
        setTimeout(function () {
            end_loader();
        }, 1500)
    })
    const toggle = document.getElementById("menu-toggle");
    const nav = document.getElementById("nav");

    toggle.addEventListener("click", () => {
        nav.classList.toggle("show");
    });
    // $(".openbtn").click(function () {
    //     $(this).toggleClass('active');
    //     $(".global").toggleClass("open");
    // });

})
