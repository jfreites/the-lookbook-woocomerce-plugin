(function($) {
    'use strict';

    $(function() {
        const $container = $('.lookbook-admin-editor__image-container');
        const $table = $('.lookbook-woocommerce-hotspots-table');
        let activeRow = 0;

        // --- Visual Editor Logic ---

        // Set active row on click
        $table.on('click', 'tr[data-index]', function() {
            $table.find('tr').removeClass('is-active');
            $(this).addClass('is-active');
            activeRow = $(this).data('index');
            updateMarkers();
        });

        // Click on image to place hotspot
        $container.on('click', function(e) {
            const $img = $(this).find('img');
            const offset = $img.offset();
            const width = $img.width();
            const height = $img.height();
            
            const x = ((e.pageX - offset.left) / width) * 100;
            const y = ((e.pageY - offset.top) / height) * 100;

            const $row = $table.find(`tr[data-index="${activeRow}"]`);
            $row.find('input[name*="[x]"]').val(x.toFixed(2));
            $row.find('input[name*="[y]"]').val(y.toFixed(2));

            updateMarkers();
        });

        function updateMarkers() {
            $container.find('.lookbook-admin-editor__marker').remove();

            $table.find('tbody tr').each(function() {
                const index = $(this).data('index');
                const x = $(this).find('input[name*="[x]"]').val();
                const y = $(this).find('input[name*="[y]"]').val();

                if (x && y) {
                    const $marker = $('<div class="lookbook-admin-editor__marker"></div>')
                        .text(index + 1)
                        .css({
                            left: x + '%',
                            top: y + '%'
                        });

                    if (index === activeRow) {
                        $marker.addClass('lookbook-admin-editor__marker--active');
                    }

                    $container.append($marker);
                }
            });
        }

        // Initialize markers
        updateMarkers();

        // --- Product Search (Select2) ---

        function initSelect2($element) {
            $element.selectWoo({
                ajax: {
                    url: ajaxurl,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            action: 'woocommerce_json_search_products_and_variations',
                            term: params.term,
                            security: $('#lookbook_woocommerce_nonce').val() // Use nonces if possible, but WC core usually has its own
                        };
                    },
                    processResults: function(data) {
                        const terms = [];
                        if (data) {
                            $.each(data, function(id, text) {
                                terms.push({ id: id, text: text });
                            });
                        }
                        return { results: terms };
                    },
                    cache: true
                },
                minimumInputLength: 3,
                placeholder: $element.data('placeholder') || ''
            });
        }

        $('.lookbook-product-search').each(function() {
            initSelect2($(this));
        });

        // Handle Variation Loading
        $table.on('change', '.lookbook-product-search', function() {
            const $row = $(this).closest('tr');
            const productId = $(this).val();
            const $variationSelect = $row.find('.lookbook-variation-search');

            $variationSelect.empty().append('<option value="">' + $variationSelect.data('placeholder') + '</option>').trigger('change');

            if (!productId) return;

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'lookbook_get_product_variations',
                    product_id: productId,
                    nonce: $('#lookbook_woocommerce_nonce').val()
                },
                success: function(response) {
                    if (response.success && response.data) {
                        $.each(response.data, function(id, name) {
                            $variationSelect.append(new Option(name, id));
                        });
                    }
                }
            });
        });
    });
})(jQuery);
