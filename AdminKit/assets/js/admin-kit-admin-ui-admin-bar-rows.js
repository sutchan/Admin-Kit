/**
 * Admin Kit — Admin toolbar row rendering
 *
 * @package AdminKit
 * @version 3.3.1
 */
(function ($) {
    'use strict';

    var Ui = window.AdminKit && window.AdminKit.Ui;
    if (!Ui) {
        return;
    }

    var Rows = Ui.AdminBarRows = {};

    function nodeId($node) {
        return String($node.attr('id') || '').replace(/^wp-admin-bar-/, '');
    }

    function nodeTitle($node) {
        var $link = $node.children('a.ab-item').first();

        if (!$link.length) {
            $link = $node.find('a.ab-item').first();
        }

        return $.trim($link.clone().children().remove().end().text());
    }

    Rows.readDom = function () {
        var rows = [];
        var $bar = $('#wpadminbar');

        if (!$bar.length) {
            return rows;
        }

        $bar.find('li[id^="wp-admin-bar-"]').each(function () {
            var $node = $(this);
            var id = nodeId($node);
            var parent = '';

            if (!id || id === 'root') {
                return;
            }

            var $parentList = $node.parent('ul.ab-submenu');
            if ($parentList.length) {
                parent = nodeId($parentList.parent('li'));
            }

            rows.push({
                id: id,
                parent: parent,
                title: nodeTitle($node),
                href: String($node.children('a.ab-item').attr('href') || ''),
                context: 'all',
                hidden: 0,
                new_tab: 0
            });
        });

        return rows;
    };

    Rows.mergeSaved = function (rows, saved) {
        var map = {};
        var ordered = [];
        var used = {};

        $.each(rows, function (_, row) {
            map[row.id] = row;
        });

        $.each(saved || [], function (_, item) {
            if (!item || !item.id) {
                return;
            }
            if (!map[item.id]) {
                map[item.id] = {
                    id: item.id,
                    parent: item.parent || '',
                    title: item.title || '',
                    href: item.href || '',
                    context: 'all',
                    hidden: 0,
                    new_tab: 0,
                    custom: 1
                };
            }
            map[item.id].hidden = item.hidden ? 1 : 0;
            map[item.id].new_tab = item.new_tab ? 1 : 0;
            if (item.context) {
                map[item.id].context = item.context;
            }
            if (item.title) {
                map[item.id].title = item.title;
            }
            if (item.href) {
                map[item.id].href = item.href;
            }
            if (item.parent) {
                map[item.id].parent = item.parent;
            }
        });

        $.each(saved || [], function (_, item) {
            if (item && item.id && map[item.id] && !used[item.id]) {
                ordered.push(map[item.id]);
                used[item.id] = true;
            }
        });
        $.each(rows, function (_, row) {
            if (!used[row.id]) {
                ordered.push(row);
                used[row.id] = true;
            }
        });

        return ordered;
    };

    Rows.add = function (row) {
        var $row = $('<tr>').addClass('admin-kit-admin-bar-row').attr('data-node-id', row.id);
        var $order = $('<td>').addClass('admin-kit-admin-bar-order');
        var $up = $('<button type="button" class="button-link">↑</button>');
        var $down = $('<button type="button" class="button-link">↓</button>');
        var $title = $('<td>').append($('<input type="text" class="regular-text admin-kit-admin-bar-title">').val(row.title || ''));
        // 工具栏 href 允许 # 占位与相对路径；用 text 避免浏览器原生 url 校验阻断整表提交，安全性由服务端 esc_url_raw 保证。
        var $href = $('<td>').append($('<input type="text" class="regular-text admin-kit-admin-bar-href">').val(row.href || ''));
        var $parent = $('<td>').append($('<input type="text" class="regular-text admin-kit-admin-bar-parent">').val(row.parent || ''));
        var $context = $('<td>').append($('<select class="admin-kit-admin-bar-context">')
            .append($('<option value="all">').text(Ui.messages.contextAll || 'All'))
            .append($('<option value="admin">').text(Ui.messages.contextAdmin || 'wp-admin only'))
            .append($('<option value="front">').text(Ui.messages.contextFront || 'Front end only'))
            .val(row.context || 'all'));
        var $hidden = $('<td>').append($('<input type="checkbox" class="admin-kit-admin-bar-hidden">').prop('checked', !!row.hidden));
        var $newTab = $('<td>').append($('<input type="checkbox" class="admin-kit-admin-bar-new-tab">').prop('checked', !!row.new_tab));
        var $actions = $('<td>').append($up, $down, $('<button type="button" class="button-link admin-kit-admin-bar-remove">×</button>'));

        $order.append($up, $down);
        $row.append($order, $('<td>').append($('<code>').text(row.id)), $title, $href, $parent, $context, $hidden, $newTab, $actions);
        $row.data('custom', row.custom ? 1 : 0);
        $('#admin-kit-admin-bar-rows').append($row);
    };

    Rows.render = function () {
        var saved = (Ui.data && Ui.data.adminBarItems) || [];
        var rows = Rows.mergeSaved(Rows.readDom(), saved);

        $('#admin-kit-admin-bar-rows').empty();
        $.each(rows, function (_, row) {
            Rows.add(row);
        });
        if (!rows.length) {
            Ui.message('#admin-kit-admin-bar-message', Ui.messages.adminBarEmpty, true);
        }
    };
})(jQuery);
