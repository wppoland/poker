jQuery(document).ready(function($) {
    // Tab switching
    $('.mva-tab').click(function() {
        var $this = $(this);
        var days = $this.data('days');
        
        // Update active tab
        $('.mva-tab').removeClass('active');
        $this.addClass('active');
        
        // Load articles
        loadArticles(days);
    });
    
    // Load initial data (This Week)
    loadArticles(7);
    
    function loadArticles(days) {
        var $content = $('.mva-content');
        var $loading = $('.mva-loading');
        var $articles = $('.mva-articles');
        
        $loading.show();
        $articles.empty();
        
        $.ajax({
            url: mva_widget_ajax.ajax_url,
            type: 'GET',
            data: {
                action: 'mva_get_top_articles',
                days: days,
                nonce: mva_widget_ajax.nonce
            },
            success: function(response) {
                $loading.hide();
                
                if (response.success && response.data.length > 0) {
                    var html = '';
                    $.each(response.data, function(index, article) {
                        html += '<div class="mva-article">';
                        html += '<div class="mva-rank">' + article.rank + '</div>';
                        html += '<div class="mva-title"><a href="' + article.url + '">' + article.title + '</a></div>';
                        html += '</div>';
                    });
                    $articles.html(html);
                } else {
                    $articles.html('<div class="mva-article">No articles found</div>');
                }
            },
            error: function() {
                $loading.hide();
                $articles.html('<div class="mva-article">Error loading articles</div>');
            }
        });
    }
});