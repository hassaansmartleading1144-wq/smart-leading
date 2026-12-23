<?php
/**
 * Main SEO page: the small moving picture in each "Why Choose" tile.
 * Decorative only; the tile's own text carries the meaning.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sh-art sh-art--<?php echo (int) $args['index'] + 1; ?>" aria-hidden="true">
<?php
switch ( (int) $args['index'] ) :
	case 0: // Business inputs flow into the strategy.
		?>
	<div class="sh-art__in"><span>Customers</span><span>Industry</span><span>Competition</span><span>Sales process</span></div>
	<svg viewBox="0 0 120 208" preserveAspectRatio="none"><path d="M0 23C70 23 50 104 120 104M0 77C60 77 60 104 120 104M0 131C60 131 60 104 120 104M0 185C70 185 50 104 120 104"/></svg>
	<b>Your marketing strategy</b>
		<?php
		break;
	case 1: // Rankings are the first step, not the last.
		?>
	<span>Rankings</span><span>Engagement</span><span>Leads</span><span>Conversions</span>
		<?php
		break;
	case 2: // Channels linked around one centre.
		?>
	<svg viewBox="0 0 240 200"><path d="M120 100 120 28M120 100 196 78M120 100 168 168M120 100 72 168M120 100 44 78"/><circle cx="120" cy="100" r="17"/></svg>
	<span>Search</span><span>Content</span><span>Ads</span><span>Sales</span><span>Brand</span>
		<?php
		break;
	case 3: // One search box, changing places to search.
		?>
	<div class="sh-art__box"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg><div><span>Search engines</span><span>Local search</span><span>AI discovery</span><span>AI assistants</span><span>Search engines</span></div></div>
	<i></i><i></i><i></i>
		<?php
		break;
	case 4: // Data line being drawn.
		?>
	<svg viewBox="0 0 240 180"><path class="is-grid" d="M12 40H228M12 85H228M12 130H228M12 168H228"/><path class="is-line" pathLength="1" d="M12 148 56 126 98 134 140 88 182 74 226 34"/><circle cx="98" cy="134" r="6"/><circle cx="140" cy="88" r="6"/><circle cx="226" cy="34" r="9"/></svg>
		<?php
		break;
	default: // What a client hears from us.
		foreach ( array( 'What we agreed', 'What we did', 'Why we recommend the next step' ) as $line ) :
			?>
	<span><svg viewBox="0 0 24 24"><path pathLength="1" d="m6 12.5 4 4 8-9"/></svg><?php echo esc_html( $line ); ?></span>
			<?php
		endforeach;
endswitch;
?>
</div>
