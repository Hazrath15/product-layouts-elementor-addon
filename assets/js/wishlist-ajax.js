(function($) { 
    
    function showWishlistSidebar() {
        $('#npla-sidebar-items').empty();
        $('#npla-sidebar-wrapper h5').html('Your Wishlist');
        $.ajax({
            url: wishlist_ajax_params.ajax_url,
            type: 'POST',
            data: {
                action: 'get_wishlist_sidebar',
            },
            success: function(response) {
                $('#npla-sidebar-items').html(response);
                $('#npla-sidebar-wrapper').addClass('open');
            }
        });
    }

    //Add to wishlist
    $(document).on('click', '.add-to-wishlist', function(e) {
        e.preventDefault();
    
        var button = $(this);
        var productId = button.data('product-id');
        var site_url = button.data('site-url');
        var quantity = button.closest('.cart').find('.qty').val() || 1;
    
        $.ajax({
            type: 'POST',
            url: wishlist_ajax_params.ajax_url,
            data: {
                action: 'add_to_wishlist',
                product_id: productId,
                quantity: quantity,
            },
            success: function(response) {
                $('.wishlist-message').remove(); 
                showWishlistSidebar();
                if (response.success) {
                    var productName = response.data.product_name || "Product";
    
                    var styledProductName = '<span class="wishlist-product-name">' + productName + '</span>';
                    var successMessage = styledProductName + ' added to Wishlist';
    
                    if (response.data.is_guest) {
                        var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
                        var productExists = wishlist.some(function(item) {
                            return item.product_id === productId;
                        });
    
                        if (!productExists) {
                            wishlist.push({ product_id: productId, quantity: quantity });
                            localStorage.setItem('wishlist', JSON.stringify(wishlist));
                        } else {
                            button.after('<div class="add__success-message wishlist-message text-danger">' + styledProductName + ' is already in the wishlist</div>');
                            return;
                        }
    
                        button.hide();
                        button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/my-wishlist" target="_blank" class="page-link-style"> View Wishlist </a></div> <button class="wpc-tooltip-cart wishlist-view-link" data-tooltip="Already Added"><a href="'+site_url+'/my-wishlist"><i class="fa-solid fa-heart"></i></a></button>');

                    } else {
                        button.hide();
                        button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/my-wishlist" target="_blank" class="page-link-style"> View Wishlist </a></div> <button class="wpc-tooltip-cart wishlist-view-link" data-tooltip="Already Added"><a href="'+site_url+'/my-wishlist"><i class="fa-solid fa-heart active-icon"></i></a></button>');
                    }
    
                    // updateWishlistCount();
    
                    // $('#modal__message').html(successMessage + ' <a href="'+site_url+'/my-wishlist" class="modal__view-cart">View wishlist</a>').fadeIn();
                    // setTimeout(function() {
                    //     $('#sz-product-modal').modal('hide');
                    // }, 5000);
                } else {
                    button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
                }
                setTimeout(function() {
                    $('.wishlist-message').fadeOut();
                }, 6000);
            },
            error: function() {
                button.after('<div class="add__success-message wishlist-message text-danger">Failed to add to wishlist</div>');
                setTimeout(function() {
                    $('.wishlist-message').fadeOut();
                }, 6000);
            }
        });
    });

    // Remove from wishlist
    $(document).on('click', '.remove-from-wishlist', function(e) {
        e.preventDefault();
    
        var button = $(this);
        var productName = button.data('product-name');
        // Check if the user is logged in
        if (wishlist_ajax_params.is_user_logged_in === '1') {
            // Logged-in user: Send AJAX request to remove from database
            var wishlistId = button.data('wishlist-id');
            $.ajax({
                type: 'POST',
                url: wishlist_ajax_params.ajax_url,
                data: {
                    action: 'remove_from_wishlist',
                    wishlist_id: wishlistId
                },
                success: function(response) {
                    if (response.success) {
                        // showToastMessage(productName + ' has been removed from your wishlist.', 'success');
                        button.closest('.table__content').remove();
                    } else {
                        $('.npla__wishlist-message').append('<span class="wishlist-message text-danger">' + response.data.message + '</span>');
                    }
                }
            });
        } else {
            // Non-logged-in user: Remove product from localStorage
            var productId = button.data('product-id');
            // Fetch wishlist from localStorage
            var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            
            // Filter out the item to be removed
            wishlist = wishlist.filter(function(item) {
                return item.product_id != productId;
            });
            console.log("wishlist after remove", wishlist);
    
            // Save the updated wishlist back to localStorage
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
    
            // Remove the product from the display
            button.closest('.table__content').remove();
    
            // Update the wishlist count
            updateWishlistCount();
    
            showToastMessage(productName + ' has been removed from your wishlist.', 'success');
        }
    });

    // Function to display wishlist for non-logged in user
 
    var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    if (wishlist.length > 0) {
        wishlist.forEach(function(item) {
            // Make AJAX request to get product details by product_id
            $.ajax({
                url: wishlist_ajax_params.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_product_details',
                    product_id: item.product_id
                },
                success: function(response) {
                    if (response.success) {
                        var product = response.data.product;
                        var stockStatus = product.is_in_stock ? 'In Stock' : 'Out of Stock';
                        var stockIcon = product.is_in_stock ? '<i class="ri-check-line"></i>' : '<i class="ri-close-line out__stock-color"></i>';
                        var addToCartButton = product.is_in_stock 
                        ? `  <div class="product__add-cart main__btn coupon__btn add-to-cart product-quantity" data-product-name="${product.name}" data-product-id="${product.id}">
                                <button>Add To Cart</button>
                             </div>`
                        : `<div class="button__disabled" data-product-id="${product.id}">
                               <button disabled>Add to Cart</button>
                           </div>`;
                        // Append the product to the guest wishlist table
                        $('#guest-wishlist-items').append(`
                            <tr class="table__content">
                                <td>
                                    <div class="product__content">
                                        <img src="${product.image}" alt="${product.name}">
                                        <h5><a href="${product.url}">${product.name}</a></h5>
                                    </div>
                                </td>
                                <td>${product.price}</td>
                                <td class="out__of-stock">${stockStatus}</td>
                                <td><i class="ri-delete-bin-line remove-from-wishlist" data-product-name="${product.name}" data-product-id="${product.id}"></i></td>
                                <td>
                               
                                ${addToCartButton}
                                </td>
                            </tr>
                        `);
                          // Append the product to the guest wishlist table for mobile view
                          $('#guest__wishlist-items-mobile').append(`
                            <li class="table__content">
                                <div class="wishlist__item-wrapper d-flex">
                                    <div class="product__thumbnail">
                                        <a href="${product.url}">
                                            <img src="${product.image}" alt="${product.name}">
                                        </a>
                                    </div>

                                    <div class="wishlist__product-details">
                                        <div class="product__name">
                                            <h5><a href="${product.url}">${product.name}</a></h5>
                                        </div>

                                        <table class="wishlist__details-table">
                                            <tbody>
                                                <tr>
                                                    <td class="label"></td>
                                                    <td class="value"><span>${product.price}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="additional__info-wrapper">
                                    <table class="additional__info">
                                        <tbody>
                                            <tr>
                                                <td class="label">${stockIcon}</td>
                                                <td class="value">
                                                    <span class="wishlist-in-stock">${stockStatus}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- Add to cart button -->
                                    ${addToCartButton}
                                    <!-- Remove from wishlist button -->
                                    <div class="product__remove">
                                        <i class="ri-delete-bin-line remove-from-wishlist" data-product-name="${product.name}" data-product-id="${product.id}"></i>
                                    </div>
                                </div>
                            </li>
                        `);
                    }
                }
            });
        });
    } else {
        $('#guest-wishlist-items').append('<tr><td colspan="5">Your wishlist is empty.</td></tr>');
    }
})(jQuery);