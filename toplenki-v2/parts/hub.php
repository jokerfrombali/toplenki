<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); $k = tl_kids($id, array('статья')); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><section class="phero"><div><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1><p><?php echo esc_html(get_post_meta($id, '_tl_desc', true)); ?></p></div></section>
<section class="block"><h2>Материалы раздела (<?php echo count($k); ?>)</h2><ul class="artlist"><?php foreach ($k as $a): ?><li><a href="<?php echo esc_url(get_permalink($a)); ?>"><?php echo esc_html($a->post_title); ?></a></li><?php endforeach; ?></ul></section>
<?php get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Нужна консультация?</h2><?php tl_form(array('compact' => true)); ?></section></div>
