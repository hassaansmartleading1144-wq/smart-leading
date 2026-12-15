<?php
/**
 * Web Development — case studies in the homepage fan, websites only.
 * Cards come from the published case studies that include web design, so a new
 * one appears here by itself.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = sln_get_wd_cases_section();
$cases   = function_exists( 'sln_home_case_studies' ) ? sln_home_case_studies( 5, 'web' ) : array();

if ( ! sln_wd_row_is_active( $section ) || ! $cases ) {
	return;
}

// The newest project takes the middle of the fan.
$newest = array_shift( $cases );
array_splice( $cases, (int) floor( ( count( $cases ) + 1 ) / 2 ), 0, array( $newest ) );

foreach ( $cases as &$case ) {
	// "NovaMed Urgent Care: Website Design" -> "NovaMed Urgent Care".
	$case['name'] = trim( explode( ':', $case['name'] )[0] );
}
unset( $case );

get_template_part(
	'template-parts/home/cases',
	null,
	array(
		'cases'   => $cases,
		'heading' => $section['main_heading'] ?? '',
		'accent'  => $section['highlighted_text'] ?? '',
		'id'      => 'wd-cases',
	)
);
