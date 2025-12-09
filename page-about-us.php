<?php
/**
 * Template Name: About Us Page
 * Description: A custom template for the About Us page.
 */

$context = Timber::context();
$context['post'] = Timber::get_post();

// Get the flexible content field
$context['page_content'] = get_field('about_us_page_content');

Timber::render('page-about-us.twig', $context);
