<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<?php
// Each programme is its own full-width section.
$bands       = true;
$heading_tag = 'h2';
require __DIR__ . '/programme-list.php';
