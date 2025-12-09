<?php
/**
 * Archive Template
 */

use Timber\Timber;

$context = Timber::context();
$context['posts'] = Timber::get_posts();

// Get archive title and description
$context['archive'] = [
    'title' => get_the_archive_title(),
    'description' => get_the_archive_description(),
];

// Pagination
$context['pagination'] = Timber::get_pagination();

Timber::render('archive.twig', $context);
