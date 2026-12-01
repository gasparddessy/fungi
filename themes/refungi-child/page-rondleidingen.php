<?php
/**
 * Template Name: Refungi - Visites (rondleidingen NL)
 * Slug alias so this template auto-applies to the live translated
 * Visites pages (the plain page-visites.php filename only matches
 * the slug "visites", which on the live site is an attachment, not
 * a page). Implementation lives in page-visites.php: the request
 * form replaces the Bookly widget in the booking card.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require get_stylesheet_directory() . '/page-visites.php';
