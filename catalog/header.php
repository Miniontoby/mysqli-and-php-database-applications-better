<?php
if (empty($loaded_header)) {
	include ("../functions/charset.php");
	include ("../functions/basic.php");
	dbconnect("catalog");
	include ("classes.php");

	// we store the fact that we've done this once in the global
	// variable $loaded_header, to prevent attempts at redefining
	// the functions and classes declared in the files included here.
	$loaded_header = "yes";
}
?>
