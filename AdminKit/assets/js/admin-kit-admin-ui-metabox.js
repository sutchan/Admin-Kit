/**
 * Admin Kit — Metabox manager UI
 *
 * @package AdminKit
 * @version 3.3.2
 */
(function ($) {
    'use strict';

    var Ui = window.AdminKit && window.AdminKit.Ui;

    function collect() {
        var rules = {};

        $('.admin-kit-metabox-table').each(function () {
            var $table = $(this);
            var scope = String($table.attr('data-scope') || '');

            if (!scope) {
                return;
            }

            $table.find('.admin-kit-metabox-row').each(function () {
                var $row = $(this);
                var id = String($row.attr('data-box-id') || '');
                var title = $.trim(String($row.find('.admin-kit-metabox-title').val() || ''));
                var hidden = $row.find('.admin-kit-metabox-hidden').is(':checked') ? 1 : 0;
                var closed = $row.find('.admin-kit-metabox-closed').is(':checked') ? 1 : 0;

                if (!id || (!hidden && !closed && !title)) {
                    return;
                }

                rules[scope] = rules[scope] || {};
                rules[scope][id] = { hidden: hidden, title: title, closed: closed };
            });
        });

        return rules;
    }

    function addRow() {
        var scope = String($('#admin-kit-metabox-manual-scope').val() || '');
        var id = $.trim(String($('#admin-kit-metabox-manual-id').val() || ''));
        var $table = $('#admin-kit-metabox-table-' + scope);

        if (!id || !$table.length) {
            Ui.message('#admin-kit-metabox-message', Ui.messages.metaboxScopeMissing, true);
            return;
        }
        if ($table.find('[data-box-id="' + id.replace(/"/g, '\\"') + '"]').length) {
            Ui.message('#admin-kit-metabox-message', Ui.messages.metaboxDuplicate, true);
            return;
        }

        var $row = $('<tr class="admin-kit-metabox-row">').attr('data-box-id', id);
        $row.append($('<td>').append($('<code>').text(id)));
        $row.append($('<td>').append($('<input type="text" class="regular-text admin-kit-metabox-title">').val(id)));
        $row.append($('<td>').append($('<input type="checkbox" class="admin-kit-metabox-hidden">')));
        $row.append($('<td>').append($('<input type="checkbox" class="admin-kit-metabox-closed">')));
        $table.find('tbody').append($row);
        $('#admin-kit-metabox-manual-id').val('');
        Ui.message('#admin-kit-metabox-message', '', false);
    }

    $(document).ready(function () {
        if (!$('#admin-kit-metabox-manager').length || !Ui) {
            return;
        }

        $('#admin-kit-metabox-add-rule').on('click', addRow);
        $('#admin-kit-metabox-save').on('click', function () {
            var $button = $(this);

            $button.prop('disabled', true);
            Ui.message('#admin-kit-metabox-message', Ui.messages.saving, false);
            Ui.request('admin_kit_save_ui_metabox_rules', { rules: collect() }, function () {
                Ui.message('#admin-kit-metabox-message', Ui.messages.saved, false);
            }, { selector: '#admin-kit-metabox-message', text: Ui.messages.saveError });

            window.setTimeout(function () {
                $button.prop('disabled', false);
            }, 600);
        });
    });
})(jQuery);
