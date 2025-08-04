(function($) {
    //Load More Button Ajax Js
    function initLoadMore() {
        // Bind click event
        $('.load-more-button').off('click').on('click', function() {
            loadMore($(this));
        });

        // Infinite Scroll
        let button = $('.load-more-button');
        if (button.data('infinite') === true) {
            $(window).off('scroll.loadMoreScroll').on('scroll.loadMoreScroll', function() {
                if (button.length > 0 && button.is(':visible')) {
                    let scrollTop = $(window).scrollTop(),
                        elementOffset = button.offset().top,
                        distance = elementOffset - scrollTop;

                    if (distance < window.innerHeight) {
                        loadMore(button);
                    }
                }
            });
        }
    }

    function loadMore(button) {
        const page = parseInt(button.data('page'));
        const maxPages = parseInt(button.data('max-pages'));
        const args = button.data('args');
        const ajaxArgs = button.data('ajaxargs');
        const nonce = button.data('nonce');
        const icon = button.data('html');

        $.ajax({
            url: load_more_params.ajax_url,
            type: 'POST',
            data: {
                action: 'ntpla_load_more_products',
                page: page,
                args: JSON.stringify(args),
                nonce: nonce,
                ajax_args: JSON.stringify(ajaxArgs),
            },
            beforeSend: function() {
                button.text('Loading...').prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    button.data('page', response.data.page);
                    $('.pla-products .row').append(response.data.html);

                    if (response.data.page >= maxPages) {
                        button.remove(); // no more pages
                        $(window).off('scroll.loadMoreScroll');
                    } else {
                        button.html('Load More' + icon).prop('disabled', false);
                    }
                }
            }
        });
    }
    // Run on regular page load too
    $(document).ready(function() {
        initLoadMore();
    });

    //Data Table Inialization
    function initDataTable() {
        let $tableWrap = $('#productTable');

        // Check if table exists to prevent errors
        if (!$tableWrap.length) return;

        // Avoid re-initializing
        if ( $.fn.DataTable.isDataTable('#productTable') ) return;

        let enableSearch = $tableWrap.data('enable-search') === true || $tableWrap.data('enable-search') === 'true';
        let enablePagination = $tableWrap.data('enable-pagination') === true || $tableWrap.data('enable-pagination') === 'true';
        let pageLengthValue = $tableWrap.data('page-length');

        $tableWrap.DataTable({
            scrollX: true,
            responsive: false,
            autoWidth: false,
            pageLength: pageLengthValue,
            lengthChange: false,
            searching: enableSearch,
            paging: enablePagination,
            info: enablePagination,
            language: {
                search: "Search:",
                paginate: {
                    next: "Next »",
                    previous: "« Previous"
                }
            }
        });
    }

    // Carrousel View Layout
    function productCarrousel() {
        let dataAttribute = $('.plaProductCarrousel');
        let enableLoop = dataAttribute.data('loop');
        let autoplay = dataAttribute.data('autoplay');
        let autoplaySpeed = dataAttribute.data('autoplay-speed');
        let autoplayDuration = dataAttribute.data('autoplay-duration');
        let slidesToShow = dataAttribute.data('slides-to-show');
        let slidesToShowTab = dataAttribute.data('slides-to-show-tablet');
        let slidesToShowMobile = dataAttribute.data('slides-to-show-mobile');
        let slidesToScroll = dataAttribute.data('slides-to-scroll');
        let slidesToScrollTab = dataAttribute.data('slides-to-scroll-tablet');
        let slidesToScrollMobile = dataAttribute.data('slides-to-scroll-mobile');
        
        const swiper = new Swiper('.plaProductCarrousel', {
            loop: (enableLoop) === 'yes' ? true : false,
            spaceBetween: 30,
            slidesPerView: slidesToShowMobile,
            // slidesPerGroup: slidesToScrollMobile,
            speed: autoplaySpeed,
            autoplay: (autoplay === 'yes') ? {
                delay: autoplayDuration,
                disableOnInteraction: false,
            } : false,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: slidesToShowTab,
                    slidesPerGroup: slidesToScrollTab,
                },
                768: {
                    slidesPerView: slidesToShowTab,
                    slidesPerGroup: slidesToScrollTab,
                },
                1024: {
                    slidesPerView: slidesToShow,
                    slidesPerGroup: slidesToScroll,
                }
            }
        });
    }
    productCarrousel();

    function loadTabContent(tab) {
        const $container = $('.product-layouts-tabs .npla-tab-content');
        const tabType = $('.product-layouts-tabs').data('tab-levels');
        var ajaxArgs = $('.product-layouts-tabs').data('ajax-args');
        $container.html('<div class="loading">Loading...</div>');
        $container.data('paged', 1);

        $.ajax({
            type: 'POST',
            url: load_more_params.ajax_url,
            data: {
                action: 'ntpla_load_product_tab_content',
                tab: tab,
                tabType: JSON.stringify(tabType),
                ajaxArgs: JSON.stringify(ajaxArgs),
            },
            
            success: function (response) {
                if (response.success) {
                    $container.html(response.data.html);
                } else {
                    $container.html('<div class="error">Error loading content</div>');
                }
            },
            error: function () {
                $container.html('<div class="error">Request failed</div>');
            }
        });
    }

    function tabFunactionality() {
        $('.npla-tab-link').on('click', function () {
            $('.npla-tab-link').removeClass('active');
            $(this).addClass('active');

            const tab = $(this).data('tab');
            loadTabContent(tab);
        });
        // Load default tab content
        $('.npla-tab-link').first().trigger('click');
    }
    tabFunactionality();

    $(document).on('click', '.npla-load-more-btn', function () {
        const loadMoreBtn = $(this);
        const tab = loadMoreBtn.data('tab');
        const container = $('.npla-tab-content');
        let paged = parseInt(container.data('paged')) + 1;

        const tabType = $('.product-layouts-tabs').data('tab-levels');
        const ajaxArgs = $('.product-layouts-tabs').data('ajax-args');

        loadMoreBtn.text('Loading...');

        $.ajax({
            type: 'POST',
            url: load_more_params.ajax_url,
            data: {
                action: 'ntpla_load_product_tab_content',
                tab: tab,
                tabType: JSON.stringify(tabType),
                ajaxArgs: JSON.stringify(ajaxArgs),
                paged: paged,
            },
            success: function (response) {
                if (response.success) {
                    // Append new products
                    container.append(response.data.html);

                    // Update current page
                    container.data('paged', paged);

                    // Hide button if no more
                    if (!response.data.has_more) {
                        loadMoreBtn.closest('.npla-load-more-wrapper').remove();
                        loadMoreBtn.remove();
                    } else {
                        loadMoreBtn.text('See More');
                        $('.npla-load-more-wrapper').not(':last').remove();

                    }
                } else {
                    loadMoreBtn.remove();
                }
            },
            error: function () {
                loadMoreBtn.text('Failed to load');
            }
        });
    });

    function showCartSidebar() {
        $.ajax({
            url: load_more_params.ajax_url,
            type: 'POST',
            data: {
                action: 'wpc_get_cart_contents',
            },
            success: function(response) {
                if (response.success) {
                    $('#wpc-cart-items').html(response.data);
                    $('#wpc-cart-sidebar').addClass('open');
                } else {
                    alert(response.data);
                }
            }
        });
    }

    $(document).on('click', '#npla-close-sidebar', function(e) {
        $('#npla-sidebar-wrapper').removeClass('open');
    });

    // For frontend and Elementor preview mode Data table
    $(window).on('elementor/frontend/init', function() {
        // Register your function for the specific widget or section
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope, $) {
            initDataTable();
        });
    });

    //Load More Button Ajax Js
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope, $) {
            initLoadMore();
        });
    });

    //Load Product Carrousel Js
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope, $) {
            productCarrousel();
        });
    });

    //Load Product Tab Js
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope, $) {
            tabFunactionality();
        });
    });

})(jQuery);