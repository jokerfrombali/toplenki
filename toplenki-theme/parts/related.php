<?php if (!defined('ABSPATH')) exit;
$l = json_decode((string) get_post_meta(get_the_ID(), '_tl_links', true), true);
if ($l): ?><section class="block"><h2>Связанные страницы</h2><ul class="linkgrid"><?php foreach ($l as $x): $p = get_page_by_path(trim($x[0], '/'), OBJECT, 'page'); if (!$p) continue; ?><li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html($x[1]); ?></a></li><?php endforeach; ?></ul></section><?php endif; ?>
