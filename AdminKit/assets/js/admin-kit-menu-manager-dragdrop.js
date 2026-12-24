/**
 * Admin Kit — 后台菜单管理拖拽排序
 *
 * 顶级菜单与子菜单的拖拽状态与放置逻辑，从 admin-kit-menu-manager-ui.js 拆分。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    window.AdminKit = window.AdminKit || {};
    window.AdminKit.MenuUI = window.AdminKit.MenuUI || {};

    var dragged = null;
    var subDragged = null;

    function clearDragState() {
        $('#admin-kit-menu-list .admin-kit-menu-item').removeClass('dragging drag-over-top drag-over-bottom');
        $('#admin-kit-menu-list .admin-kit-menu-subitem').removeClass('dragging');
        $('#admin-kit-menu-list .admin-kit-menu-sublist').removeClass('drag-over');
        dragged = null;
        subDragged = null;
    }

    window.AdminKit.MenuUI.bindDragAndDrop = function () {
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
    };
})(jQuery);
