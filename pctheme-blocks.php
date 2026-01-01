<?php
/**
 * Plugin Name: Pctheme Blocks
 * Description: Custom Gutenberg blocks with Tailwind CSS
 * Version: 1.0.0
 * Author: Palash Chandra
 */

if (!defined('ABSPATH')) exit;

// Register blocks on init
function pctheme_blocks_register() {
    // Register hero block
    if (file_exists(__DIR__ . '/blocks/hero/block.json')) {
        register_block_type(__DIR__ . '/blocks/hero');
    }
    
    // Register feature grid block
    if (file_exists(__DIR__ . '/blocks/feature-grid/block.json')) {
        register_block_type(__DIR__ . '/blocks/feature-grid');
    }
    
    // Register card block
    if (file_exists(__DIR__ . '/blocks/card/block.json')) {
        register_block_type(__DIR__ . '/blocks/card');
    }
}
add_action('init', 'pctheme_blocks_register');

// Enqueue block editor scripts
function pctheme_blocks_enqueue() {
    // Enqueue the combined block script
    wp_enqueue_script(
        'pctheme-blocks-js',
        plugin_dir_url(__FILE__) . 'build/index.js',
        array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n', 'wp-block-editor'),
        filemtime(plugin_dir_path(__FILE__) . 'build/index.js')
    );
}
add_action('enqueue_block_editor_assets', 'pctheme_blocks_enqueue');

// Add custom block category
function pctheme_blocks_category($categories) {
    return array_merge(
        $categories,
        array(
            array(
                'slug'  => 'pctheme',
                'title' => 'Pctheme Blocks',
            ),
        )
    );
}
add_filter('block_categories_all', 'pctheme_blocks_category', 10, 2);