/**
 * Admin Kit — Admin UI shared AJAX helper
 *
 * @package AdminKit
 * @version 3.2.0
 */
(function ($) {
    'use strict';

    window.AdminKit = window.AdminKit || {};
    window.AdminKit.Ui = window.AdminKit.Ui || {};

    var Ui = window.AdminKit.Ui;
    var data = window.adminKitUi || {};

    Ui.data = data;
    Ui.messages = data.messages || {};

    Ui.message = function (selector, text, isError) {
        $(selector).removeClass('is-error is-success')
            .addClass(isError ? 'is-error' : 'is-success')
            .text(text || '');
    };

    Ui.request = function (action, payload, onSuccess, errorText) {
        if (!data.ajaxUrl) {
            return;
        }

        $.ajax({
            url: data.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: $.extend({ action: action, _wpnonce: data.nonce }, payload || {})
        }).done(function (response) {
            if (response && response.success) {
                if (onSuccess) {
                    onSuccess(response);
                }
                return;
            }
            if (errorText) {
                Ui.message(errorText.selector, (response && response.message) || errorText.text, true);
            }
        }).fail(function () {
            if (errorText) {
                Ui.message(errorText.selector, errorText.text, true);
            }
        });
    };
})(jQuery);
