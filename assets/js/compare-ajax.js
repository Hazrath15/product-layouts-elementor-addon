(function($) {

    function showCompareSidebar() {
        $('#npla-sidebar-items').empty();
        $('#npla-sidebar-wrapper h5').html('Products Compare');
        $.ajax({
            url: compare_ajax_params.ajax_url,
            type: 'POST',
            data: {
                action: 'get_compare_sidebar',
            },
            success: function(response) {
                $('#npla-sidebar-items').html(response);
                $('#npla-sidebar-wrapper').addClass('open');
            }
        });
    }

    $(document).on('click', '.wpc-compare-button', function(e) {
        e.preventDefault();

        var button = $(this);
        var product_id = button.data('product-id');
        var site_url = button.data('site-url');

        $.ajax({
            url: compare_ajax_params.ajax_url,
            type: 'POST',
            data: {
                action: 'npla_compare_product',
                product_id: product_id,
            },
            success: function(response) {
                $('.wishlist-message').remove();
                showCompareSidebar();
                if (response.success) {
                    var productName = response.data.product_name || "Product";
                    var styledProductName = '<span class="compare-product-name">' + productName + '</span>';
                    var successMessage = styledProductName + ' added to Compare List';

                    button.hide();
                    button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/products-compare" target="_blank" class="page-link-style"> View Compare</a></div> <button class="wpc-tooltip-cart wishlist-view-link" data-tooltip="Already Added"><a href="'+site_url+'/products-compare"><i class="fa-solid fa-shuffle active__icon-cart"></i></a></button>');

                    $('#modal__message').html(successMessage + ' <a href="'+site_url+'/products-compare" target="_blank" class="modal__view-cart">View Compare</a>').fadeIn();

                    // Update compare count dynamically
                    var compareCount = $('.compare-count').text();
                    $('.compare-count').text(parseInt(compareCount) + 1);

                    // Update remaining slots dynamically
                    var remainingSlots = 3 - response.data.compare_count;
                    $('.compare-remaining').text(remainingSlots + ' slots remaining');

                    setTimeout(function() {
                        $('#sz-product-modal').modal('hide');
                    }, 5000);
                } else {
                    button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
                }
                setTimeout(function() {
                    $('.wishlist-message').fadeOut();
                }, 6000);
            }
        });
    });
})(jQuery);