jQuery(document).ready(function($) {

    // Initialize Select2
    // Use a class that identifies normal selects, not select2's generated elements
    // The sticky bar ones
    $('#apaf-quick-cidade, #apaf-quick-bairro').select2({
        width: 'resolve', // Use CSS width
        minimumResultsForSearch: 5 // Hide search if few items
    });

    // The modal ones
    $('.apaf-select2-modal').select2({
        width: '100%',
        dropdownParent: $('#apaf-modal') // Fix for Select2 inside modal
    });

    // Handle Pretensao Toggle (Sticky Bar)
    // When radio changes, update hidden input in advanced form
    $('input[name="sticky_pretensao"]').on('change', function() {
        var val = $(this).val();
        $('#apaf-modal-pretensao').val(val);
    });

    // Initialize hidden input with default checked radio
    var initialPretensao = $('input[name="sticky_pretensao"]:checked').val();
    if(initialPretensao) {
        $('#apaf-modal-pretensao').val(initialPretensao);
    }


    // Modal Toggle
    var modal = $('#apaf-modal');
    $('#apaf-open-advanced').on('click', function(e) {
        e.preventDefault();
        modal.show();
    });
    $('.apaf-close-modal').on('click', function() {
        modal.hide();
    });
    $(window).on('click', function(e) {
        if ($(e.target).is(modal)) {
            modal.hide();
        }
    });

    // Price Slider
    var minPriceInput = $('#apaf-min-price');
    var maxPriceInput = $('#apaf-max-price');
    var min = 20000;
    var max = 1000000;

    $('#apaf-price-slider').slider({
        range: true,
        min: min,
        max: max,
        values: [20000, 1000000],
        slide: function(event, ui) {
            minPriceInput.val(ui.values[0]);
            maxPriceInput.val(ui.values[1]);
        }
    });

    // Sync Inputs with Slider
    minPriceInput.on('change', function() {
        var val = parseInt($(this).val());
        if(val < min) val = min;
        if(val > parseInt(maxPriceInput.val())) val = parseInt(maxPriceInput.val());
        $('#apaf-price-slider').slider('values', 0, val);
    });

    maxPriceInput.on('change', function() {
        var val = parseInt($(this).val());
        if(val > max) val = max;
        if(val < parseInt(minPriceInput.val())) val = parseInt(minPriceInput.val());
        $('#apaf-price-slider').slider('values', 1, val);
    });

    // Number Buttons Logic (Beds, Baths, Garages)
    $('.apaf-num-btn').on('click', function() {
        var group = $(this).closest('.apaf-btn-group');
        var val = $(this).data('val');

        // Remove active class from siblings
        group.find('.apaf-num-btn').removeClass('active');
        // Add active class to clicked
        $(this).addClass('active');

        // Update hidden input
        group.find('input[type="hidden"]').val(val);
    });

    // Search Validation & AJAX
    $('#apaf-modal-search-btn').on('click', function(e) {
        e.preventDefault();

        var citySelect = $('#apaf-cidade');
        var cityVal = citySelect.val();

        // Remove previous error
        citySelect.next('.select2-container').find('.select2-selection').removeClass('apaf-error');

        if (!cityVal) {
            alert('Por favor, selecione uma cidade.');
            // Add red border to Select2 container
            citySelect.next('.select2-container').find('.select2-selection').addClass('apaf-error');
            return;
        }

        // Collect Form Data
        var formData = $('#apaf-advanced-form').serialize();
        formData += '&action=apaf_search_properties';
        formData += '&nonce=' + apaf_obj.nonce;

        // Perform AJAX
        $.ajax({
            url: apaf_obj.ajax_url,
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#apaf-results').html('<div class="apaf-loading">Carregando...</div>');
                modal.hide(); // Close modal on search
            },
            success: function(response) {
                $('#apaf-results').html(response);
            },
            error: function() {
                $('#apaf-results').html('<div class="apaf-error-msg">Ocorreu um erro. Tente novamente.</div>');
            }
        });
    });

    // Sticky Search Button
    $('#apaf-search-btn-sticky').on('click', function() {
        // Validation for sticky bar city?
        // The modal requires it. Sticky bar should probably too for consistency.
        // But maybe sticky bar has different requirement? "Validation: In JS, if user clicks 'Buscar' and City is empty".
        // This usually refers to the main form action.
        // However, if the sticky bar is a shortcut, it should follow rules.

        var cityVal = $('#apaf-quick-cidade').val();

        if (!cityVal) {
             alert('Por favor, selecione uma cidade.');
             // Highlight sticky city
             $('#apaf-quick-cidade').next('.select2-container').find('.select2-selection').addClass('apaf-error');
             // Remove error on change (Select2 event)
             $('#apaf-quick-cidade').on('select2:select', function(){
                 $(this).next('.select2-container').find('.select2-selection').removeClass('apaf-error');
             });
             return;
        }

        var formData = {
            action: 'apaf_search_properties',
            nonce: apaf_obj.nonce,
            cidade: cityVal,
            bairro: $('#apaf-quick-bairro').val(),
            pretensao: $('input[name="sticky_pretensao"]:checked').val()
        };

        $.ajax({
            url: apaf_obj.ajax_url,
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#apaf-results').html('<div class="apaf-loading">Carregando...</div>');
            },
            success: function(response) {
                $('#apaf-results').html(response);
            },
             error: function() {
                $('#apaf-results').html('<div class="apaf-error-msg">Ocorreu um erro. Tente novamente.</div>');
            }
        });
    });

});
