<?php
use Fuel\Core\Asset;
use Fuel\Core\Event;
use Fuel\Core\Response;

\Autoloader::add_core_namespace('AllinOneAccessibility');
// Register the module's assets folder
Asset::add_path(__DIR__ . DS . 'assets' . DS, 'aioa');

// Preload your JS file into that group
Asset::js('js/allinoneaccessibility.js', [], 'aioa');
