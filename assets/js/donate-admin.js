/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */

// assets/js/donate-admin.js
jQuery(function($) {
    $('.wcmd-color-picker').wpColorPicker();
    $('.wcmd-admin-tabs [data-wcmd-tab]').on('click', function() {
        const tab = $(this).data('wcmd-tab');
        $('.wcmd-admin-tabs [data-wcmd-tab]').removeClass('nav-tab-active').attr('aria-selected', 'false');
        $(this).addClass('nav-tab-active').attr('aria-selected', 'true');
        $('.wcmd-admin-panel').prop('hidden', true);
        $('#wcmd-panel-' + tab).prop('hidden', false);
    });
    $('#wcmd_upload_btn').on('click', function(e) {
        e.preventDefault();
        let frame = wp.media({ multiple: false }).on('select', function() {
            let url = frame.state().get('selection').first().toJSON().url;
            $('#wcmd_btn_img').val(url);
            $('#wcmd_preview').attr('src', url);
            $('#wcmd_preview_wrap').prop('hidden', false);
        }).open();
    });
    $('#wcmd_btn_img').on('input', function() {
        const url = $(this).val();
        if (url) {
            $('#wcmd_preview').attr('src', url);
            $('#wcmd_preview_wrap').prop('hidden', false);
        } else {
            $('#wcmd_preview_wrap').prop('hidden', true);
        }
    });
    $('#wcmd_run_test').on('click', function() {
        $.post(wcmdAjax.url, { action: 'wcmd_test_connection', nonce: wcmdAjax.nonce }, function(res) {
            let cls = res.success ? 'notice-success' : 'notice-error';
            $('#wcmd_test_result').html('<div class="notice ' + cls + ' inline"><p>' + $('<div>').text(res.data).html() + '</p></div>');
        });
    });
});
