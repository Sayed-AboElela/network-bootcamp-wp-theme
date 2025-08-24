<?php

require_once __DIR__ . '/helpers.php';

foreach (glob(__DIR__ . '/*/init.php') as $file) {
    require $file;
}
