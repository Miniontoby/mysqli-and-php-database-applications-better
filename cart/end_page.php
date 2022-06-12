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
Name: end_page.php
Purpose: This script prints out a form allowing the user to go the
checkout page (checkout.php) and then closes the HTML page.

It is accessed by an include statement at the bottom of the pages
of this application.

*/

// don't print out a button to go to checkout.php if that's where we are
if (!stristr($REQUEST_URI,"checkout")) {
	print start_form(regular_url("checkout.php?sessid=".session_id()));
//	print start_form(secure_url("checkout.php?sessid=".session_id()));
	print submit_field("checkout","Check Out");
	print end_form();
}
$_SESSION['cart'] = $cart;
$_SESSION['last_item'] = $last_item;
$_SESSION['email'] = $email;

?>

</body>
</html>
