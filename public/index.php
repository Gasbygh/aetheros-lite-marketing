<?php
// BlackRaven checks each visit before the page is served (theraventech.com).
// The guard and its settings live outside the website folder, so a deploy never touches them.
// If they aren't there, or anything goes wrong in them, the page is served as usual.
$root = $_SERVER['DOCUMENT_ROOT'] ?? __DIR__;
$guard = dirname(rtrim($root, '/')) . '/blackraven/guard.php';
if (is_file($guard)) {
    require $guard;
}
header('Content-Type: text/html; charset=UTF-8');
readfile(__DIR__ . '/index.html');
