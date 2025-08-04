(function($) { 
    $(document).on('click', '.benariz__quickview-button', function(e) {
    
        e.preventDefault();

        var productId = $(this).data('product-id');

        $.ajax({
            url: quick_view_ajax_params.ajax_url,
            type: 'POST',
            data: {
                action: 'quick_view',
                product_id: productId
            },
            success: function(response) {
                $('#sz-product-modal .modal-body').html(response);
                $('#sz-product-modal').modal('show');

                // var swiper = new Swiper('.swiper__container-quickview', {
                //     slidesPerView: 1,
                //     spaceBetween: 10,
                //     pagination: {
                //         el: '.swiper-pagination',
                //         clickable: true,
                //     },
                //     navigation: {
                //         nextEl: '.swiper-button-next',
                //         prevEl: '.swiper-button-prev',
                //     },
                //     loop: true,
                // });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    });
}(jQuery));