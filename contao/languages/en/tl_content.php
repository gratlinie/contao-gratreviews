<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['tl_content']['gr_source_legend'] = 'Reviews';
$GLOBALS['TL_LANG']['tl_content']['gr_summary_legend'] = 'Links';
$GLOBALS['TL_LANG']['tl_content']['gr_list_legend'] = 'Selection and display';
$GLOBALS['TL_LANG']['tl_content']['gr_notice_legend'] = 'Authenticity notice';

$GLOBALS['TL_LANG']['tl_content']['grSources'] = ['Sources', 'Show reviews of these sources (back end → Reviews).'];
$GLOBALS['TL_LANG']['tl_content']['grLinks'] = ['Links to the review profile', 'Link below the rating. “Write a review” is only available for Google.'];
$GLOBALS['TL_LANG']['tl_content']['grLinkOptions'] = ['reviews' => 'All reviews (Google or ProvenExpert)', 'write' => 'Write a review'];
$GLOBALS['TL_LANG']['tl_content']['grLimit'] = ['Number', '0 = all.'];
$GLOBALS['TL_LANG']['tl_content']['grOrder'] = ['Order', ''];
$GLOBALS['TL_LANG']['tl_content']['grOrderOptions'] = ['featured' => 'Featured first, then newest', 'date' => 'Newest first', 'rating' => 'Best first', 'random' => 'Random'];
$GLOBALS['TL_LANG']['tl_content']['grMinRating'] = ['At least', ''];
$GLOBALS['TL_LANG']['tl_content']['grMinRatingOptions'] = [1 => '1 star', 2 => '2 stars', 3 => '3 stars', 4 => '4 stars', 5 => '5 stars'];
$GLOBALS['TL_LANG']['tl_content']['grOnlyText'] = ['Text only', 'Skip reviews without text (stars only).'];
$GLOBALS['TL_LANG']['tl_content']['grLayout'] = ['Layout', ''];
$GLOBALS['TL_LANG']['tl_content']['grLayoutOptions'] = ['grid' => 'Grid', 'slider' => 'Slider'];
$GLOBALS['TL_LANG']['tl_content']['grNoLinks'] = ['Without links', 'Do not link the name and the origin (Google, ProvenExpert).'];
$GLOBALS['TL_LANG']['tl_content']['grShowNotice'] = ['Show notice', 'Required in Germany (§ 5b (3) UWG) wherever reviews are shown. If summary and list are shown together, one notice is enough.'];
$GLOBALS['TL_LANG']['tl_content']['grNotice'] = ['Authenticity notice', 'Required in Germany (§ 5b (3) UWG): whether and how you verify that reviews come from real customers. Empty: default text depending on the source.'];
