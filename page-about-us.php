<?php
/**
 * Template Name: About Us Page
 * Description: A custom template for the About Us page.
 */

$context = Timber::context();
$context['post'] = Timber::get_post();
Timber::render('page-about-us.twig', $context);
