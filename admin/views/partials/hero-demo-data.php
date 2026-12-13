<?php
/**
 * Data for the hero widget demo, same content as the Guidami website widget preview.
 * Keep in sync with the website (icons, order, labels).
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

return array(
	'svgs'       => array(
		'zoom'              => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 19L9.5 5L15 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 14.5H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 8V12M21 10H17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
		'letter-spacing'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M 11 5 V 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M 5 5 H 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M 4 15 H 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M 6 18 L 4 15 L 6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M 16 18 L 18 15 L 16 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'line-height'       => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 7H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M9 12H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M9 17H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M5 4L5 20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M3 7L5 4L7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 17L5 20L7 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'align'             => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 10H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 14H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 18H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'alt-text-check'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/><path d="M21 15L16 10L5 21" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4 7H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 10H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'dyslexia-font'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 18V9C6 7.34315 7.34315 6 9 6H10C11.6569 6 13 7.34315 13 9V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 13H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15 12C15 12 16 11 17 11C19.2091 11 20 12.7909 20 15C20 17.2091 19.2091 19 17 19C16 19 15 18 15 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M16.5 13.5C17.5 13.5 18 14 18 15C18 16 17.5 16.5 16.5 16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'magnifier'         => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="currentColor"/></svg>',
		'reading-mask'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M2 10H22" stroke="currentColor" stroke-width="1.5"/><path d="M2 14H22" stroke="currentColor" stroke-width="1.5"/></svg>',
		'reading-guide'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12H22" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/><path d="M12 2V22" stroke="currentColor" stroke-width="1.5"/></svg>',
		'contrast'          => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 21V3C16.9706 3 21 7.02944 21 12C21 16.9706 16.9706 21 12 21Z" fill="currentColor"/><path d="M3 12H7M3 15H9M3 9H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'night-mode'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5"/><path d="M12 2V4M12 20V22M4.93 4.93L6.34 6.34M17.66 17.66L19.07 19.07M2 12H4M20 12H22M6.34 17.66L4.93 19.07M19.07 4.93L17.66 6.34" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'saturation'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="6" stroke="currentColor" stroke-width="1.5" stroke-dasharray="2 2"/></svg>',
		'color-blindness'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" stroke="currentColor" stroke-width="1.5"/></svg>',
		'blue-light'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><line x1="12" y1="4" x2="12" y2="20" stroke="currentColor" stroke-width="1.5"/></svg>',
		'smart-contrast'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 2V22M2 12H22" stroke="currentColor" stroke-width="1.5"/></svg>',
		'heading-highlight' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12H20M4 5V19M20 5V19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'link-highlight'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 12C14 14.2091 12.2091 16 10 16H6C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8H7M10 12C10 9.79086 11.7909 8 14 8H18C20.2091 8 22 9.79086 22 12C22 14.2091 20.2091 16 18 16H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'show-descriptions' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" stroke="currentColor" stroke-width="1.5"/><path d="M7 8H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M7 12H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M7 16H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'stop-animations'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="6" y="4" width="4" height="16" fill="currentColor"/><rect x="14" y="4" width="4" height="16" fill="currentColor"/></svg>',
		'hide-images'       => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 3L21 21" stroke="currentColor" stroke-width="1.5"/></svg>',
		'mute-sounds'       => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 5L6 9H2V15H6L11 19V5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M23 9L17 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M17 9L23 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'tooltips'          => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 16V12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'transcripts'       => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="1.5"/><path d="M8 9h8" stroke="currentColor"/><path d="M8 13h6" stroke="currentColor"/></svg>',
		'slide-control'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M10 12L14 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 8L8 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M16 8L16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		'nav-help'          => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" stroke="currentColor" stroke-width="1.5"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="1.5"/></svg>',
		'cursor'            => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 3L10.07 19.97L12.58 12.58L19.97 10.07L3 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
	),
	'order'      => array(
		'texts'    => array( 'zoom', 'letter-spacing', 'line-height', 'align', 'alt-text-check', 'dyslexia-font', 'magnifier', 'reading-mask', 'reading-guide' ),
		'colors'   => array( 'contrast', 'night-mode', 'saturation', 'color-blindness', 'blue-light', 'smart-contrast' ),
		'tools'    => array( 'heading-highlight', 'link-highlight', 'show-descriptions', 'stop-animations', 'hide-images', 'mute-sounds' ),
		'contents' => array( 'tooltips', 'transcripts', 'slide-control', 'nav-help', 'cursor' ),
	),
	'categories' => array(
		'texts'    => __( 'Texts', 'guidami' ),
		'colors'   => __( 'Colors', 'guidami' ),
		'tools'    => __( 'Tools', 'guidami' ),
		'contents' => __( 'Contents', 'guidami' ),
	),
	'features'   => array(
		'zoom'              => __( 'Text Size', 'guidami' ),
		'letter-spacing'    => __( 'Letter Spacing', 'guidami' ),
		'line-height'       => __( 'Line Height', 'guidami' ),
		'align'             => __( 'Align', 'guidami' ),
		'alt-text-check'    => __( 'Check Alt Text', 'guidami' ),
		'dyslexia-font'     => __( 'Dyslexia Font', 'guidami' ),
		'magnifier'         => __( 'Magnifier', 'guidami' ),
		'reading-mask'      => __( 'Reading Mask', 'guidami' ),
		'reading-guide'     => __( 'Reading Guide', 'guidami' ),
		'contrast'          => __( 'Contrast', 'guidami' ),
		'night-mode'        => __( 'Dark Mode', 'guidami' ),
		'saturation'        => __( 'Saturation', 'guidami' ),
		'color-blindness'   => __( 'Color Blindness', 'guidami' ),
		'blue-light'        => __( 'Blue Light Filter', 'guidami' ),
		'smart-contrast'    => __( 'Smart Contrast', 'guidami' ),
		'heading-highlight' => __( 'Highlight Headings', 'guidami' ),
		'link-highlight'    => __( 'Highlight Links', 'guidami' ),
		'show-descriptions' => __( 'Show Descriptions', 'guidami' ),
		'stop-animations'   => __( 'Stop Animations', 'guidami' ),
		'hide-images'       => __( 'Hide Images', 'guidami' ),
		'mute-sounds'       => __( 'Mute Sounds', 'guidami' ),
		'tooltips'          => __( 'Show Tooltips', 'guidami' ),
		'transcripts'       => __( 'Transcripts', 'guidami' ),
		'slide-control'     => __( 'Slide Control', 'guidami' ),
		'nav-help'          => __( 'Nav Help', 'guidami' ),
		'cursor'            => __( 'Cursor Size', 'guidami' ),
	),
	'logo_check' => 'M232.2,386.82l21.84-21.84c0,0,23.65,25.4,24.53,24.53c0.87-0.87,103.05-103.05,103.05-103.05l21.96,21.96 L278.05,433.95l-46.43-46.43L232.2,386.82z',
	'logo_ring'  => 'M379.61,390.37c0,57.33-46.48,103.81-103.81,103.81c-57.34,0-103.82-46.48-103.82-103.81 c0-57.33,46.48-103.81,103.82-103.81c23.7,0,45.54,7.94,63.01,21.32l-22.24,22.24c-11.6-7.85-25.59-12.44-40.66-12.44 c-40.09,0-72.59,32.5-72.59,72.58c0,40.09,32.5,72.58,72.59,72.58c40.08,0,72.58-32.49,72.58-72.58c0-2.35-0.11-4.68-0.33-6.97 l26.06-26.05C377.71,367.65,379.61,378.79,379.61,390.37z',
);
