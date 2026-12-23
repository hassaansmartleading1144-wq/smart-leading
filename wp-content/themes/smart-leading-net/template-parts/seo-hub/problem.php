<?php
/**
 * Main SEO page: problems, as five panels that open one at a time.
 * Moved below Services with shorter copy (owner, 23 Dec 2026).
 * The scenes are illustrations, hidden from screen readers.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$row = static function ( $left, $right = '', $lost = false ) {
	return '<div class="sh-row' . ( $lost ? ' is-lost' : '' ) . '"><b>' . esc_html( $left ) . '</b>' . ( $right ? '<span>' . esc_html( $right ) . '</span>' : '' ) . '</div>';
};
$bars = static function ( $heights, $class = '' ) {
	$out = '<div class="sh-bars ' . esc_attr( $class ) . '">';
	foreach ( $heights as $i => $h ) {
		$out .= '<i style="--i:' . (int) $i . ';--h:' . (int) $h . '%"></i>';
	}
	return $out . '</div>';
};

$problems = array(
	array(
		'icon'  => 'search',
		'title' => 'Your Competitors Are Ranking Ahead of You',
		'text'  => 'Customers find them first, and most never scroll far enough to find you.',
		'scene' => $row( 'Competitor A', 'Position 1' ) . $row( 'Competitor B', 'Position 2' ) . $row( 'Competitor C', 'Position 3' ) . '<div class="sh-gap">...</div>' . $row( 'Your business', 'Page 2', true ),
	),
	array(
		'icon'  => 'sparkle',
		'title' => 'Your Brand Is Missing From AI Recommendations',
		'text'  => 'People ask AI who to hire. If it can\'t find clear information about you, it names someone else.',
		'scene' => '<div class="sh-ask">Who should I hire near me?</div>' . $row( '1. Competitor A' ) . $row( '2. Competitor B' ) . $row( 'Your business', 'Not mentioned', true ),
	),
	array(
		'icon'  => 'users',
		'title' => 'Your Website Receives Traffic but Few Inquiries',
		'text'  => 'Visitors arrive, don\'t find an answer or a reason to trust you, and leave.',
		'scene' => '<b>Visitors</b>' . $bars( array( 48, 56, 62, 70, 78, 90, 100 ) ) . '<b>Inquiries</b>' . $bars( array( 30, 20, 34, 24, 30, 22, 30 ), 'sh-bars--low' ),
	),
	array(
		'icon'  => 'pipeline',
		'title' => 'Your Marketing Activities Are Disconnected',
		'text'  => 'When your website, SEO, ads and follow-up run separately, leads slip through the gaps.',
		'scene' => '<div class="sh-apps">' . $row( 'Website' ) . $row( 'SEO' ) . $row( 'Ads' ) . $row( 'Follow-up' ) . '</div>',
	),
	array(
		'icon'  => 'chart',
		'title' => 'You Cannot Measure Your Marketing Performance',
		'text'  => 'The phone rings, but nobody can say which marketing made it ring.',
		'scene' => $row( 'New call', 'Source unknown', true ) . $row( 'New form', 'Source unknown', true ) . $row( 'New booking', 'Source unknown', true ),
	),
);
?>

<section class="sh-problem" aria-labelledby="sh-problem-heading">
	<div class="sls-container">
		<div class="sh-split">
			<?php sln_seo_hub_heading( 'sh-problem-heading', 'Is Your Business Being Found', 'Where Customers Make Decisions?' ); ?>
			<p>Having a website is not enough if potential customers cannot find it. These are the five places businesses lose them.</p>
		</div>
		<ul class="sh-leaks" data-sh-leaks>
			<?php foreach ( $problems as $i => $problem ) : ?>
				<li class="sh-leak">
					<?php echo sln_home_icon( $problem['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="sh-scene" aria-hidden="true"><?php echo $problem['scene']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></div>
					<h3><button type="button" aria-controls="sh-leak-<?php echo (int) $i; ?>"><?php echo esc_html( $problem['title'] ); ?></button></h3>
					<p id="sh-leak-<?php echo (int) $i; ?>"><?php echo esc_html( $problem['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
