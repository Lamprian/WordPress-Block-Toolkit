<?php
if (!defined('ABSPATH')) exit;
add_action('admin_menu',function(){add_menu_page('WordPress Block Toolkit','Block Toolkit','manage_options','wbt-toolkit','wbt_admin','dashicons-layout',58);});
add_action('admin_enqueue_scripts',function($hook){if ($hook==='toplevel_page_wbt-toolkit') wp_enqueue_style('wbt-admin',WBT_URL.'assets/admin.css',array(),WBT_VERSION);});
add_action('admin_post_wbt_save',function(){
    if (!current_user_can('manage_options')) wp_die('Access denied.');
    check_admin_referer('wbt_save');
    $enabled = isset($_POST['enabled']) && is_array($_POST['enabled']) ? array_map('sanitize_key',wp_unslash($_POST['enabled'])) : array();
    update_option('wbt_disabled',array_values(array_diff(array_keys(wbt_catalog()),$enabled)));
    update_option('wbt_extensions',isset($_POST['extensions']));
    wp_safe_redirect(admin_url('admin.php?page=wbt-toolkit&saved=1')); exit;
});
function wbt_admin(){
    if (!current_user_can('manage_options')) return;
    $enabled=wbt_enabled();
    ?>
    <div class="wrap wbt-admin"><header class="wbt-hero"><span>WORDPRESS DEVELOPMENT TOOLS / V1.0.0</span><h1>WordPress Block Toolkit</h1><p>Build better pages with the native WordPress editor.</p></header>
    <?php if(isset($_GET['saved'])): ?><div class="notice notice-success is-dismissible"><p>Settings saved.</p></div><?php endif; ?>
    <div class="wbt-stats"><div><span>Custom blocks</span><strong>8</strong></div><div><span>Enabled</span><strong><?php echo count($enabled); ?></strong></div><div><span>Disabled</span><strong><?php echo 8-count($enabled); ?></strong></div></div>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="wbt_save"><?php wp_nonce_field('wbt_save'); ?>
    <h2>Block library</h2><p>Disabled blocks are hidden from the inserter. Existing content remains registered.</p><div class="wbt-library">
    <?php foreach(wbt_catalog() as $slug=>$title): ?><label class="wbt-item"><span class="dashicons dashicons-layout"></span><span><strong><?php echo esc_html($title); ?></strong><small><?php echo esc_html('wbt/'.$slug); ?></small></span><input type="checkbox" name="enabled[]" value="<?php echo esc_attr($slug); ?>" <?php checked(isset($enabled[$slug])); ?>></label><?php endforeach; ?>
    </div><h2>Editor extensions</h2><label class="wbt-item"><span><strong>Core block styling controls</strong><small>Responsive visibility, spacing, border, shadow, hover and entrance effects.</small></span><input type="checkbox" name="extensions" value="1" <?php checked(get_option('wbt_extensions',true)); ?>></label>
    <?php submit_button('Save settings'); ?></form><footer>WordPress Block Toolkit · 1.0.0 · GPL-2.0-or-later</footer></div><?php
}
