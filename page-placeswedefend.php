<?php
/**
 * Template Name: Places We Defend Page
 * Description: A custom template for the Places We Defend page.
 */

$context = Timber::context();
$context['post'] = Timber::get_post();

// Get the flexible content field
$context['page_content'] = get_field('places_we_defend_page_content');

Timber::render('page-placeswedefend.twig', $context);
