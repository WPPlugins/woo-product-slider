jQuery(document).ready(function ($) {

    $('.wps-product-section').each(function (index) {

        var custom_id = $(this).attr('id');
        var sp_wps_conf = $.parseJSON($(this).closest('.wps-slider-section').find('.sp-wps-conf').text());

        if (custom_id != '') {
            jQuery('#' + custom_id).slick({
                infinite: true,
                dots: (sp_wps_conf.wps_show_pagination) == "true" ? true : false,
                pauseOnHover: (sp_wps_conf.wps_pause_on_hover) == "true" ? true : false,
                slidesToShow: parseInt(sp_wps_conf.wps_number_of_column),
                speed: parseInt(sp_wps_conf.wps_scroll_speed),
                arrows: (sp_wps_conf.wps_show_navigation) == "true" ? true : false,
                prevArrow: "<div class='slick-prev'><i class='sp-wps-font-icon icon-angle-left'></i></div>",
                nextArrow: "<div class='slick-next'><i class='sp-wps-font-icon icon-angle-right'></i></div>",
                slidesToScroll: 1,
                autoplay: (sp_wps_conf.wps_auto_play) == "true" ? true : false,
                autoplaySpeed: parseInt(sp_wps_conf.wps_auto_play_speed),
                swipe: (sp_wps_conf.wps_touch_swipe) == "true" ? true : false,
                draggable: (sp_wps_conf.wps_mouse_draggable) == "true" ? true : false,
                rtl: (sp_wps_conf.wps_rtl) == "true" ? true : false,
                responsive: [
                    {
                        breakpoint: 1100,
                        settings: {
                            slidesToShow: parseInt(sp_wps_conf.wps_number_of_column_desktop)
                        }
                    },
                    {
                        breakpoint: 990,
                        settings: {
                            slidesToShow: parseInt(sp_wps_conf.wps_number_of_column_tablet)
                        }
                    },
                    {
                        breakpoint: 650,
                        settings: {
                            slidesToShow: parseInt(sp_wps_conf.wps_number_of_column_mobile)
                        }
                    }
                ]

            }); // Slick end

        }
    });

});
