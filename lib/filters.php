<?php
/**
 * Small helpers for pages that filter a list through ?query parameters
 * (marketplace categories/teams, tournament games, ...).
 */

/** Read a positive integer id from the query string, or null when missing/invalid. */
function query_id(string $name): ?int
{
    $value = filter_input(INPUT_GET, $name, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value ?: null;
}

/**
 * Build a page URL that keeps the current filters, with some of them changed.
 * A filter set to null is dropped from the URL.
 *
 *   filter_url('marketplace.php', ['team' => 3, 'category' => 1], ['category' => null], 'products')
 *   => "marketplace.php?team=3#products"
 */
function filter_url(string $page, array $current, array $changes = [], string $anchor = ''): string
{
    $query = array_filter(array_merge($current, $changes), fn($v) => $v !== null);
    return $page
        . ($query ? '?' . http_build_query($query) : '')
        . ($anchor !== '' ? '#' . $anchor : '');
}
