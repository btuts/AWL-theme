<?php
/**
 * Default page template
 */

$context = Timber::context();
$context['post'] = Timber::get_post();
Timber::render('page.twig', $context);
