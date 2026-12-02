<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */
error_reporting(E_ALL);

$loader = include realpath(__DIR__ . '/../vendor/autoload.php');
$loader->add('Volcanus\CsvParser\Test', __DIR__);
