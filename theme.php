<?php
// Har HTML page me common design apne aap jodta hai
ob_start(function ($html) {
    $tags = '<link href="https://fonts.googleapis.com/css2?family=Overpass:wght@400;600;800&display=swap" rel="stylesheet">'
          . '<link rel="stylesheet" href="' . BASE . '/assets/theme.css"><script src="' . BASE . '/assets/app.js"></script>';
    return str_ireplace('</head>', $tags . '</head>', $html);
});
