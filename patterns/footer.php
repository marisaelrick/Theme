<?php
/**
 * Title: footer
 * Slug: hoat/footer
 * Inserter: no
 */
?>
<!-- wp:group {"metadata":{"name":"Footer wrapper"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-contrast-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:group {"metadata":{"name":"Links"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"className":"","customStyle":{"style":{"width":"790px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"top","width":""} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column -->

<!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"Text block"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"left","level":3,"className":"full-width text-nowrap","textColor":"contrast","fontSize":"x-small"} -->
<h3 class="wp-block-heading has-text-align-left full-width text-nowrap has-contrast-color has-text-color has-x-small-font-size"><?php esc_html_e('Contact', 'hoat');?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"left","className":"full-width","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast"} -->
<p class="has-text-align-left full-width has-contrast-color has-text-color has-link-color"><?php /* Translators: 1. is a 'br' HTML element, 2. is a 'br' HTML element */ 
echo sprintf( esc_html__( '123 Green Valley Way Denver, CO 80201%1$sPhone: (303) 555-0123%2$sEmail: info@gvrhoa.com', 'hoat' ), '<br>', '<br>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":""} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:group {"metadata":{"name":"Text block"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"left","level":3,"className":"full-width text-nowrap","textColor":"contrast","fontSize":"x-small"} -->
<h3 class="wp-block-heading has-text-align-left full-width text-nowrap has-contrast-color has-text-color has-x-small-font-size"><?php esc_html_e('About Us', 'hoat');?></h3>
<!-- /wp:heading -->

<!-- wp:site-tagline {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Map"},"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"margin":{"top":"0","bottom":"0"}}},"gradient":"hard-gradient-bottom","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-hard-gradient-bottom-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:cover {"dimRatio":0,"overlayColor":"transparent","isUserOverlayColor":true,"minHeight":600,"minHeightUnit":"px","isDark":false,"align":"wide","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-light" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:600px"><span aria-hidden="true" class="wp-block-cover__background has-transparent-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:jetpack/map {"align":"wide","points":[{"placeTitle":"North Dayton Street","title":"North Dayton Street","caption":"123 North Dayton Street, Denver, Colorado 80010, United States","id":"address.966971355329086","coordinates":{"longitude":-104.875676,"latitude":39.719045000000001}}],"zoom":11,"mapCenter":{"lng":-104.875676,"lat":39.719045000000001},"markerColor":"#067a2c33","className":"is-style-default"} -->
<div class="wp-block-jetpack-map is-style-default alignwide" data-map-style="default" data-map-details="true" data-points="[{&quot;placeTitle&quot;:&quot;North Dayton Street&quot;,&quot;title&quot;:&quot;North Dayton Street&quot;,&quot;caption&quot;:&quot;123 North Dayton Street, Denver, Colorado 80010, United States&quot;,&quot;id&quot;:&quot;address.966971355329086&quot;,&quot;coordinates&quot;:{&quot;longitude&quot;:-104.875676,&quot;latitude&quot;:39.719045}}]" data-zoom="11" data-map-center="{&quot;lng&quot;:-104.875676,&quot;lat&quot;:39.719045}" data-marker-color="#067a2c33" data-show-fullscreen-button="true"><ul><li><a href="https://www.google.com/maps/search/?api=1&amp;query=39.719045,-104.875676">North Dayton Street</a></li></ul></div>
<!-- /wp:jetpack/map --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"var:preset|spacing|70","metadata":{"name":"XL"}} -->
<div style="height:var(--wp--preset--spacing--70)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"metadata":{"name":"Bottom"},"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"textAlign":"left","level":1,"align":"wide","className":"wp-block-heading has-tasa-orbiter-display-font-family","style":{"color":{"text":"rgba(1,40,14,1)"}}} -->
<h1 class="wp-block-heading alignwide has-text-align-left has-tasa-orbiter-display-font-family has-text-color" style="color:rgba(1,40,14,1)"><?php esc_html_e('Green Valley Ranch Homeowner Association', 'hoat');?></h1>
<!-- /wp:heading -->

<!-- wp:spacer {"height":"var:preset|spacing|50","metadata":{"name":"M"}} -->
<div style="height:var(--wp--preset--spacing--50)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color has-link-color"><?php esc_html_e('©&nbsp;2025&nbsp;Green Valley Ranch HOA. All rights reserved.', 'hoat');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color has-link-color"><?php esc_html_e('Designed with WordPress.', 'hoat');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"var:preset|spacing|80","metadata":{"name":"XXL"}} -->
<div style="height:var(--wp--preset--spacing--80)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div>
<!-- /wp:group -->