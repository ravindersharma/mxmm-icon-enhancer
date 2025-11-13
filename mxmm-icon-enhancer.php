<?php
/**
 * Plugin Name: MXMM Icon Enhancer
 * Description: Automatically adds icons & small descriptions to Max Mega Menu items using data attributes.
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {

    wp_register_style('mxmm-icon-style', false);
    wp_enqueue_style('mxmm-icon-style');

    wp_add_inline_style('mxmm-icon-style', "
        .mmm-item {
            display: flex !important;
            align-items: center;
            gap: 10px;
        }
        .mmm-item img {
            width: 20px; height: 20px; object-fit: contain;
        }
        .mmm-item .mmm-title { font-weight: 600; }
        .mmm-item .mmm-desc {
            display: block;
            font-size: 12px;
            opacity: .7;
        }
    ");

    wp_register_script('mxmm-icon-js', false, ['jquery'], false, true);
    wp_enqueue_script('mxmm-icon-js');

    wp_add_inline_script('mxmm-icon-js', "
        jQuery(function($){
            $('.mega-menu-item[data-icon]').each(function(){
                const a = $(this).find('> a');
                if (!a.length) return;

                const icon = $(this).data('icon');
                const desc = $(this).data('desc') || '';
                const text = a.text();

                a.html(`
                    <span class=\"mmm-item\">
                        <img src=\"${icon}\" alt=\"\">
                        <span>
                            <span class=\"mmm-title\">${text}</span>
                            ${desc ? `<span class=\"mmm-desc\">${desc}</span>` : ''}
                        </span>
                    </span>
                `);
            });
        });
    ");
});
