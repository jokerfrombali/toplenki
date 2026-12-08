<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><article class="block"><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1><div class="desc"><?php the_content(); ?></div></article>
<?php get_template_part('parts/related'); get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Оставить заявку</h2><?php tl_form(array()); ?></section></div>
