<?php

// These are applied in order in views/partials/topnav.partial.php
$shared_styles = [
    'reset',
    'nav'
];

require path_to('controllers/shared/mode.php');

$mode_style = $mode . "-mode";

// Add the mode stylesheet name (light-mode or dark-mode) to the end of $shared_styles array.
// One way of pushing an element onto the end of an array.
// See also array_push(), array_merge(), array union operator (+), and spread operator(...).
$shared_styles[] = $mode_style;
