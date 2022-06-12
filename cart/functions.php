<?php
/*
********************************************************
*** This script from MySQL/PHP Database Applications ***
***         by Jay Greenspan and Brad Bulger         ***
***                                                  ***
***   You are free to resuse the material in this    ***
***   script in any manner you see fit. There is     ***
***   no need to ask for permission or provide       ***
***   credit.                                        ***
********************************************************
*/

/*
Application: Shopping Cart
Described in: Chapter 14
Name: functions.php
Purpose: This script defines functions used by this application.

It is accessed by an include statement in header.php.

*/

// string keep_shopping ([int category_id [, int product_id]])
// This function prints out an HTML form that will call the
// display page of the application (display.php), submitting
// category and product ID values passed in as arguments (if any).
function keep_shopping($category_id=0,$product_id=0) {
	// use the regular_url() function (defined in /book/functions/basic.php) to create an
	// absolute URL going to the normal, non-secure server for this site, in case this function
	// is called by a page being displayed by the secure server.
	return start_form(regular_url("display.php")) . hidden_field("category_id", $category_id) . hidden_field("product_id", $product_id) . submit_field("continue","Continue Shopping") . end_form();
}
?>
