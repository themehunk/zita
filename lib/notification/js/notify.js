jQuery(document).ready(function($) {
    // Handle button clicks for activating plugins
    $('#activate-zita-pro').on('click', function() {
        var pluginSlug = $(this).data('slug');
        handlePluginAction(pluginSlug, 'activate');
    });

    $('#activate-zita-site-library').on('click', function() {
        var pluginSlug = $(this).data('slug');
        handlePluginAction(pluginSlug, 'activate');
    });

    $('#install-zita-site-library').on('click', function() {
        var pluginSlug = $(this).data('slug');
        handlePluginAction(pluginSlug, 'install');
    });

    $('#go-to-starter-sites').on('click', function() {
        window.location.href = theme_data.redirectUrl;
    });

    function handlePluginAction(pluginSlug, action) {
         $('.left .loader').show();
        $.ajax({
            url: theme_data.ajax_url,
            type: 'POST',
            data: {
                action: 'zita_install_and_activate_callback',
                security: theme_data.security,
                plugin_slug: pluginSlug
            },
          success: function(response) {
                $('.left .loader').hide();
                if (response && response.success) {
                    $('#go-to-starter-sites').prop('disabled', false);
                    $('#activate-zita-pro, #activate-zita-site-library, #install-zita-site-library').text('Activated').prop('disabled', true);
                } else {
                    alert('Error: ' + (response && response.data && response.data.message ? response.data.message : 'Request failed'));
                }
            },
            error: function(xhr, status, error) {
                 $('.left .loader').hide();
                // Error occurred during AJAX request
                console.error('Error:', error);
            }
        });
    }

   $('.th-shop-mania-wrapper-banner').on('click', 'a.notice-dismiss', function(e) {
        e.preventDefault();

        var confirmation = confirm('Are you sure you want to close the banner?');
        if (confirmation) {
            var link = $(this).attr('href');
            if (link) {

                // Set the cookie to prevent the notice from showing again for 12 days
                var date = new Date();
                date.setTime(date.getTime() + (12 * 24 * 60 * 60 * 1000));
                document.cookie = "zita_thms_time=" + date.getTime() + "; expires=" + date.toUTCString() + "; path=/";

                // Redirect to set the cookie
                window.location.href = link;
            }
        }
    });

});


