jQuery(document).ready(function($) {
    // Only run on single post pages
    if (typeof mva_ajax !== 'undefined' && mva_ajax.post_id) {
        // Record view
        $.ajax({
            url: mva_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'mva_record_view',
                post_id: mva_ajax.post_id,
                nonce: mva_ajax.nonce
            },
            success: function(response) {
                // View recorded successfully
            },
            error: function() {
                // Silent fail - don't show errors to users
            }
        });
    }
});