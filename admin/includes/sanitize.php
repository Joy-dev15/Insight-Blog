<?php

require_once __DIR__ . "/../../vendor/autoload.php";

$config = HTMLPurifier_Config::createDefault();

$config->set(
    "HTML.Allowed",
    "p,br,strong,em,u,ul,ol,li,a[href|title],h2,h3,blockquote,img[src|alt|width|height]"
);

$purifier = new HTMLPurifier($config);