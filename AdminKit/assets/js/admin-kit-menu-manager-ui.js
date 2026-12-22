/**
 * Admin Kit — 后台菜单管理界面交互
 *
 * 拖拽排序、上下移动、子菜单展开、显示状态与设置表单联动。
 *
 * @package AdminKit
 * @version 3.3.1
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    var Menu = window.AdminKit && window.AdminKit.Menu;
    var dragged = null;
    var subDragged = null;

    function clearDragState() {
        $('#admin-kit-menu-list .admin-kit-menu-item').removeClass('dragging drag-over-top drag-over-bottom');
        $('#admin-kit-menu-list .admin-kit-menu-subitem').removeClass('dragging');
        $('#admin-kit-menu-list .admin-kit-menu-sublist').removeClass('drag-over');
        dragged = null;
        subDragged = null;
    }

    function bindDragAndDrop() {
        var $list = $('#admin-kit-menu-list');

        $list.on('dragstart', '.admin-kit-menu-item', function (event) {
            dragged = this;

            if (event.originalEvent && event.originalEvent.dataTransfer) {
                event.originalEvent.dataTransfer.effectAllowed = 'move';
                event.originalEvent.dataTransfer.setData('text/plain', $(this).attr('data-slug'));
            }

            $(this).addClass('dragging');
        });

        $list.on('dragover', '.admin-kit-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                return;
            }

            var rect = this.getBoundingClientRect();
            var after = event.originalEvent.clientY > rect.top + rect.height / 2;

            $(this).toggleClass('drag-over-bottom', after)
                .toggleClass('drag-over-top', !after);
        });

        $list.on('dragleave', '.admin-kit-menu-item', function () {
            $(this).removeClass('drag-over-top drag-over-bottom');
        });

        $list.on('drop', '.admin-kit-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                clearDragState();
                return;
            }

            var $target = $(this);

            if ($target.hasClass('drag-over-bottom')) {
                $target.after(dragged);
            } else {
                $target.before(dragged);
            }

            clearDragState();
        });

        $list.on('dragstart', '.admin-kit-menu-subitem', function (event) {
            subDragged = this;
            event.stopPropagation();

            if (event.originalEvent && event.originalEvent.dataTransfer) {
                event.originalEvent.dataTransfer.effectAllowed = 'move';
            }

            $(this).addClass('dragging');
        });

        $list.on('dragover', '.admin-kit-menu-sublist', function (event) {
            if (!subDragged) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            $(this).addClass('drag-over');
        });

        $list.on('dragleave', '.admin-kit-menu-sublist', function () {
            $(this).removeClass('drag-over');
        });

        $list.on('drop', '.admin-kit-menu-sublist', function (event) {
            if (!subDragged) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            var $listItem = $(this);
            var parent = String($listItem.attr('data-parent') || '');
            var child = String($(subDragged).attr('data-slug') || '');

            if (parent && child && parent !== child) {
                $(subDragged).attr('data-parent', parent);
                $listItem.append(subDragged);
                $listItem.prop('hidden', false);
            }

            clearDragState();
        });

        $list.on('dragend', '.admin-kit-menu-item', clearDragState);
    }

    function bindControls() {
        $('#admin-kit-menu-save').on('click', Menu.save);
        $('#admin-kit-menu-reset').on('click', Menu.reset);

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-toggle-submenu', function () {
            var $button = $(this);
            var expanded = $button.attr('aria-expanded') === 'true';
            var $sub = $('#' + $button.attr('aria-controls'));

            $button.attr('aria-expanded', expanded ? 'false' : 'true');
            $sub.prop('hidden', expanded);
        });

        $('#admin-kit-menu-expand-all').on('click', function () {
            $('.admin-kit-menu-toggle-submenu').attr('aria-expanded', 'true');
            $('.admin-kit-menu-sublist').prop('hidden', false);
        });

        $('#admin-kit-menu-collapse-all').on('click', function () {
            $('.admin-kit-menu-toggle-submenu').attr('aria-expanded', 'false');
            $('.admin-kit-menu-sublist').prop('hidden', true);
        });

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-move-up, .admin-kit-menu-move-down', function () {
            var $item = $(this).closest('.admin-kit-menu-item');

            if ($(this).hasClass('admin-kit-menu-move-up')) {
                $item.prev('.admin-kit-menu-item').before($item);
            } else {
                $item.next('.admin-kit-menu-item').after($item);
            }
        });

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-sub-move-up, .admin-kit-menu-sub-move-down', function () {
            var $button = $(this);
            var $item = $button.closest('.admin-kit-menu-subitem');

            // 只在同一父菜单的子列表内移动，且不得越过父项自身条目（顶级菜单链接依赖它位于首位）。
            if ($button.hasClass('admin-kit-menu-sub-move-up')) {
                var $prev = $item.prev('.admin-kit-menu-subitem');

                if ($prev.length && String($prev.data('slug')) !== String($prev.data('parent'))) {
                    $prev.before($item);
                }
            } else {
                $item.next('.admin-kit-menu-subitem').after($item);
            }
        });

        $('#admin-kit-menu-list').on('change', '.admin-kit-menu-visible, .admin-kit-menu-sub-visible', function () {
            $(this).closest('li').toggleClass('is-hidden', !this.checked);
        });

        $('#admin-kit-menu-hide-all').on('click', function () {
            if (!window.confirm(Menu.messages ? Menu.messages.confirmHideAll : 'Hide all visible menu items?')) {
                return;
            }

            $('.admin-kit-menu-visible:not(:disabled), .admin-kit-menu-sub-visible:not(:disabled)')
                .prop('checked', false)
                .trigger('change');
            Menu.save();
        });

        $('#admin-kit-menu-custom-add').on('click', function () {
            var slug = $.trim(String($('#admin-kit-menu-custom-new-slug').val() || '')).replace(/[^a-zA-Z0-9_-]/g, '-');
            var title = $.trim(String($('#admin-kit-menu-custom-new-title').val() || ''));
            var url = $.trim(String($('#admin-kit-menu-custom-new-url').val() || ''));
            var parent = $.trim(String($('#admin-kit-menu-custom-new-parent').val() || ''));

            if (!slug || (!url && !$('#admin-kit-menu-custom-new-separator').is(':checked'))) {
                return;
            }

            var $row = $($('#admin-kit-menu-custom-template').html());
            $row.attr('data-slug', slug);
            $row.find('.admin-kit-menu-custom-slug-text').text(slug);
            $row.find('.admin-kit-menu-custom-title').val(title || slug);
            $row.find('.admin-kit-menu-custom-url').val(url);
            $row.find('.admin-kit-menu-custom-parent').val(parent);
            $row.find('.admin-kit-menu-custom-separator').prop('checked', $('#admin-kit-menu-custom-new-separator').is(':checked'));
            $('#admin-kit-menu-custom-list').append($row);

            $('#admin-kit-menu-custom-new-slug, #admin-kit-menu-custom-new-title, #admin-kit-menu-custom-new-url, #admin-kit-menu-custom-new-parent').val('');
            $('#admin-kit-menu-custom-new-separator').prop('checked', false);
        });

        $('#admin-kit-menu-custom-list').on('click', '.admin-kit-menu-custom-remove', function () {
            var warning = (Menu.messages && Menu.messages.confirmDeleteCustom)
                ? Menu.messages.confirmDeleteCustom
                : 'Remove this custom menu item? It will be deleted after saving.';
            if (!window.confirm(warning)) {
                return;
            }
            $(this).closest('tr').remove();
        });
    }

    function syncSubmitButton() {
        var isMenuTab = $('#admin-kit-tab-menu').hasClass('active');
        $('#admin-kit-settings-submit').toggle(!isMenuTab);
    }

    $(document).ready(function () {
        if (!$('#admin-kit-menu-manager').length || !Menu) {
            return;
        }

        bindDragAndDrop();
        bindControls();
        syncSubmitButton();

        $('.admin-kit-tab-button').on('click', function () {
            window.setTimeout(syncSubmitButton, 0);
        });

        $('#admin-kit-settings-form').on('submit', function (event) {
            if ($('#admin-kit-tab-menu').hasClass('active')) {
                event.preventDefault();
                window.setTimeout(Menu.save, 0);
            }
        });
    });
})(jQuery);
