<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NTPLA_Quick_View_Modal
 *
 * This class is responsible for generating the quick view modal.
 */
class NTPLA_Quick_View_Modal {

    public function __construct() {
        add_action('wp_footer', [$this, 'npla_product_quick_view_modal']);
    }
    
    function npla_product_quick_view_modal() {
        ?>
            <div id="sz-product-modal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content product__details-slider benariz__popup-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Product Options</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- Product details will be loaded here via AJAX -->
                        </div>
                    </div>
                </div>
            </div>
        <?php
    }
}