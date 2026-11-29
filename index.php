<?php
/**
 * Classic fallback required by WordPress. This is a block theme, so pages are
 * rendered from templates/index.html and the other files in templates/; this
 * file only runs if block templates are unavailable.
 */
defined('ABSPATH') || exit;

get_header();
?>

<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding: 40px 20px;">
  <!-- wp:post-title {"textAlign":"center"} /-->
  <!-- wp:post-content {"layout":{"type":"constrained"}} /-->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->

<?php
get_footer();
?>
