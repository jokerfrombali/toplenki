<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); $faq = json_decode((string) get_post_meta($id, '_tl_faq', true), true) ?: array(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><article class="block"><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1>
<?php foreach ($faq as $f): ?><details class="qa"><summary><?php echo esc_html($f[0]); ?></summary><p><?php echo esc_html($f[1]); ?></p></details><?php endforeach; ?>
<div class="desc"><?php the_content(); ?></div></article><?php get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Не нашли ответ?</h2><?php tl_form(array('compact' => true)); ?></section></div>
