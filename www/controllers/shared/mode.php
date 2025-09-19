<?php

function allowable_mode($some_mode)
{
    return strcasecmp("light", $some_mode) == 0 || strcasecmp("dark", $some_mode) == 0;
}

$provided_mode = $_GET['mode'] ?? 'light';

$mode = allowable_mode($provided_mode) ? $provided_mode : 'light';
