<?php
/**
 * Template Name: Places We Defend Child Page
 * Description: A custom template for the Places We Defend Child page.
 */

$context = Timber::context();
$context['post'] = Timber::get_post();
    
// Get the flexible content field
$context['page_content'] = get_field('places_we_defend_child_page_content');

Timber::render('page-placeswedefendchild.twig', $context);