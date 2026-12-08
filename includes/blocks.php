<?php
if (!defined('ABSPATH')) exit;
// Κοινός κατάλογος για τον editor και το διαχειριστικό.
function wbt_catalog() {
    return array('info-box'=>'Advanced Info Box','accordion'=>'Accordion & FAQ','tabs'=>'Advanced Tabs','counter'=>'Animated Counter','post-grid'=>'Advanced Post Grid','notice'=>'Notice Box','countdown'=>'Countdown Timer','comparison'=>'Before & After Image');
}
function wbt_enabled() {
    $disabled = (array) get_option('wbt_disabled', array());
    return array_diff_key(wbt_catalog(), array_flip($disabled));
}
add_filter('block_categories_all', function($categories) {
    $categories[] = array('slug'=>'wbt','title'=>'WordPress Block Toolkit');
    return $categories;
});
add_action('init', function() {
    wp_register_script('wbt-editor', WBT_URL.'assets/editor.js', array('wp-blocks','wp-element','wp-block-editor','wp-components','wp-hooks','wp-compose','wp-server-side-render','wp-i18n'), WBT_VERSION, true);
    wp_register_style('wbt-style', WBT_URL.'assets/blocks.css', array(), WBT_VERSION);
    wp_register_script('wbt-view', WBT_URL.'assets/view.js', array(), WBT_VERSION, true);
    foreach (wbt_catalog() as $slug=>$title) {
        $args = array();
        if ($slug === 'post-grid') $args['render_callback'] = 'wbt_render_posts';
        register_block_type(WBT_DIR.'blocks/'.$slug, $args);
    }
});
add_action('enqueue_block_editor_assets', function() {
    wp_enqueue_script('wbt-editor');
    wp_enqueue_style('wbt-style');
    wp_add_inline_script('wbt-editor', 'window.wbtSettings = '.wp_json_encode(array('enabled'=>array_keys(wbt_enabled()),'extensions'=>(bool)get_option('wbt_extensions', true))).';', 'before');
});
// Οι απενεργοποιήσεις αφορούν μόνο τον inserter, όχι υπάρχον περιεχόμενο.
add_filter('allowed_block_types_all', function($allowed) {
    $disabled = array_diff_key(wbt_catalog(), wbt_enabled());
    if (!$disabled || $allowed === false) return $allowed;
    if ($allowed === true) $allowed = array_keys(WP_Block_Type_Registry::get_instance()->get_all_registered());
    return array_values(array_diff($allowed, array_map(function($slug){return 'wbt/'.$slug;}, array_keys($disabled))));
});
function wbt_render_posts($attributes) {
    $count = max(1,min(12,(int)($attributes['count'] ?? 3)));
    $columns = max(1,min(4,(int)($attributes['columns'] ?? 3)));
    $args = array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>$count,'ignore_sticky_posts'=>true,'no_found_rows'=>true);
    if (!empty($attributes['category'])) $args['cat'] = absint($attributes['category']);
    $query = new WP_Query($args);
    $html = '<div '.get_block_wrapper_attributes(array('class'=>'wbt-post-grid wbt-cols-'.$columns)).'>';
    foreach ($query->posts as $post) {
        $html .= '<article class="wbt-post">';
        if (has_post_thumbnail($post)) $html .= get_the_post_thumbnail($post,'medium_large',array('loading'=>'lazy'));
        $html .= '<h3><a href="'.esc_url(get_permalink($post)).'">'.esc_html(get_the_title($post)).'</a></h3><p>'.esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt($post)),24)).'</p></article>';
    }
    if (!$query->posts) $html .= '<p>'.esc_html__('No posts found.','wordpress-block-toolkit').'</p>';
    return $html.'</div>';
}
// Οι επεκτάσεις εφαρμόζονται και σε ήδη αποθηκευμένα core blocks.
add_filter('render_block', function($content,$block) {
    $a = $block['attrs'] ?? array();
    if (empty($block['blockName']) || strpos($block['blockName'],'core/') !== 0 || !class_exists('WP_HTML_Tag_Processor')) return $content;
    $classes = wbt_extension_classes($a);
    if (!$classes) return $content;
    $p = new WP_HTML_Tag_Processor($content);
    if (!$p->next_tag()) return $content;
    foreach ($classes as $class) $p->add_class($class);
    wp_enqueue_style('wbt-style');
    return $p->get_updated_html();
},10,2);
function wbt_extension_classes($a) {
    $classes=array();
    foreach (array('Desktop','Tablet','Mobile') as $device) if (!empty($a['wbtHide'.$device])) $classes[]='wbt-hide-'.strtolower($device);
    foreach (array('Spacing'=>array('small','medium','large'),'Border'=>array('thin','thick','rounded'),'Shadow'=>array('soft','strong'),'Hover'=>array('lift','fade'),'Animation'=>array('fade','slide')) as $key=>$values) {
        $value=$a['wbt'.$key]??'';
        if (in_array($value,$values,true)) $classes[]='wbt-'.strtolower($key).'-'.$value;
    }
    return $classes;
}
// Το CSS των extensions πρέπει να είναι διαθέσιμο πριν από το wp_head.
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('wbt-style');});
add_filter('register_block_type_args',function($args,$name){
    if(strpos($name,'core/')!==0) return $args;
    foreach(array('Desktop','Tablet','Mobile') as $device) $args['attributes']['wbtHide'.$device]=array('type'=>'boolean','default'=>false);
    foreach(array('Spacing','Border','Shadow','Hover','Animation') as $key) $args['attributes']['wbt'.$key]=array('type'=>'string','default'=>'');
    return $args;
},10,2);
