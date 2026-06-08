<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$heading = isset($heading) ? $heading : 'An Error Was Encountered';
$message = isset($message) ? $message : 'An exception occurred';

echo "\nERROR: ",
	$heading,
	"\n\n",
	$message,
	"\n\n";
