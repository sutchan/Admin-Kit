/**
 * Admin Kit — Admin toolbar customizer UI
 *
 * @package AdminKit
 * @version 3.2.5
 */
(function ($) {
    'use strict';

    var Ui = window.AdminKit && window.AdminKit.Ui;
    var Rows = Ui && Ui.AdminBarRows;

    function addCustom() {
        var id = $.trim(String($('#admin-kit-admin-bar-custom-id').val() || ''));
        var title = $.trim(String($('#admin-kit-admin-bar-custom-title').val() || ''));
        var href = $.trim(String($('#admin-kit-admin-bar-custom-href').val() || ''));
        var parent = $.trim(String($('#admin-kit-admin-bar-custom-parent').val() || ''));

        if (!id) {
            return;
        }
        if ($('#admin-kit-admin-bar-rows [data-node-id="' + id.replace(/"/g, '\\"') + '"]').length) {
            Ui.message('#admin-kit-admin-bar-message', Ui.messages.adminBarDuplicate, true);
            return;
        }

        Rows.add({ id: id, title: title, href: href, parent: parent, hidden: 0, new_tab: 0, custom: 1 });
        $('#admin-kit-admin-bar-custom-id, #admin-kit-admin-bar-custom-title, #admin-kit-admin-bar-custom-href, #admin-kit-admin-bar-custom-parent').val('');
        Ui.message('#admin-kit-admin-bar-message', '', false);
    }

    function collect() {
        var items = [];

        $('#admin-kit-admin-bar-rows .admin-kit-admin-bar-row').each(function (index) {
            var $row = $(this);
            var id = String($row.attr('data-node-id') || '');

            if (!id) {
                return;
            }
            items.push({
                id: id,
                parent: $.trim(String($row.find('.admin-kit-admin-bar-parent').val() || '')),
                context: String($row.find('.admin-kit-admin-bar-context').val() || 'all'),
                title: $.trim(String($row.find('.admin-kit-admin-bar-title').val() || '')),
                href: $.trim(String($row.find('.admin-kit-admin-bar-href').val() || '')),
                hidden: $row.find('.admin-kit-admin-bar-hidden').is(':checked') ? 1 : 0,
                new_tab: $row.find('.admin-kit-admin-bar-new-tab').is(':checked') ? 1 : 0,
                order: index
            });
        });

        return items;
    }

    $(document).ready(function () {
        if (!$('#admin-kit-admin-bar-manager').length || !Ui || !Rows) {
            return;
        }

        Rows.render();
        $('#admin-kit-admin-bar-refresh').on('click', Rows.render);
        $('#admin-kit-admin-bar-add').on('click', addCustom);

        $('#admin-kit-admin-bar-rows').on('click', '.admin-kit-admin-bar-remove', function () {
            var warning = (Ui.messages && Ui.messages.confirmRemoveToolbar)
                ? Ui.messages.confirmRemoveToolbar
                : 'Remove this toolbar node? It will be removed after saving.';
            if (!window.confirm(warning)) {
                return;
            }
            $(this).closest('tr').remove();
        }).on('click', '.admin-kit-admin-bar-order .button-link:first-child', function () {
            var $row = $(this).closest('tr');
            $row.prev('tr').before($row);
        }).on('click', '.admin-kit-admin-bar-order .button-link:last-child', function () {
            var $row = $(this).closest('tr');
            $row.next('tr').after($row);
        });

        $('#admin-kit-admin-bar-save').on('click', function () {
            var $button = $(this);

            $button.prop('disabled', true);
            Ui.message('#admin-kit-admin-bar-message', Ui.messages.saving, false);
            Ui.request('admin_kit_save_ui_admin_bar_items', { items: collect() }, function () {
                Ui.message('#admin-kit-admin-bar-message', Ui.messages.saved, false);
            }, { selector: '#admin-kit-admin-bar-message', text: Ui.messages.saveError });

            window.setTimeout(function () {
                $button.prop('disabled', false);
            }, 600);
        });
    });
})(jQuery);
