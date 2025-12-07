(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($("#spinner").length > 0) {
                $("#spinner").removeClass("show");
            }
        }, 1);
    };
    spinner();

    // Initiate the wowjs
    new WOW().init();

    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $(".sticky-top").addClass("shadow-sm").css("top", "0px");
        } else {
            $(".sticky-top").removeClass("shadow-sm").css("top", "-100px");
        }
    });

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $(".back-to-top").fadeIn("slow");
        } else {
            $(".back-to-top").fadeOut("slow");
        }
    });
    $(".back-to-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
        return false;
    });

    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000,
    });

    // Roadmap carousel
    $(".roadmap-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        dots: false,
        nav: true,
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>',
        ],
        responsive: {
            0: {
                items: 1,
            },
            576: {
                items: 2,
            },
            768: {
                items: 3,
            },
            992: {
                items: 4,
            },
            1200: {
                items: 5,
            },
        },
    });

    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>',
        ],
        responsive: {
            0: {
                items: 1,
            },
            768: {
                items: 2,
            },
            992: {
                items: 3,
            },
        },
    });

    const totalHarga = (harga) => {
        const formattedPrice = Number(harga).toLocaleString("id-ID");
        return formattedPrice;
    };

    // Mengecek apakah elemen dengan ID productPrice ada sebelum mengambil nilainya
    let price = 0;
    if ($("#productPrice").length) {
        price = parseInt(
            $("#productPrice")
                .val()
                .replace(/[^0-9]/g, "")
                .split(",")
                .join("")
        );
    }

    // Mengecek apakah elemen dengan ID productCount ada sebelum menambahkan event listener
    if ($("#productCount").length) {
        $("#productCount").on("keyup", function (e) {
            e.preventDefault();
            const total = price * e.target.value;
            $("#productTotal").val(totalHarga(total));
        });
    }

    // Order WhatsApp
    const phone = $("#phone").val();
    const urlWhatsApp = "https://api.whatsapp.com/send?phone=";

    const sendOrder = () => {
        const nameUser = $("#name").val();
        const product = $("#productName").val();
        const price = $("#productPrice").val();
        const count = $("#productCount").val();
        const address = $("#address").val();

        const message = `Halo Admin, saya ingin memesan produk ${product} dengan harga ${price} atas nama ${nameUser}. Jumlah produk yang dipesan adalah ${count}. Alamat pengiriman saya di ${address}. Mohon informasi terkait biaya pengiriman. Terima kasih.`;
        const url =
            urlWhatsApp +
            encodeURIComponent(phone) +
            "&text=" +
            encodeURIComponent(message);

        // Mengecek apakah semua input sudah terisi
        if (
            nameUser !== "" &&
            product !== "" &&
            address !== "" &&
            count !== ""
        ) {
            window.open(url);
        }
    };

    // Mengecek apakah elemen dengan ID formOrder ada sebelum menambahkan event listener
    if ($("#formOrder").length) {
        $("#formOrder").click(function (e) {
            e.preventDefault();
            sendOrder();
        });
    }
})(jQuery);
