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
Application: Problem Tracking
Described in: Chapter 13
Name: call_entry.php
Purpose: This script is a wrapper around the call_entry_form.php script.

It is accessed in three circumstances:

- The user has come directly to the application. In this case, this script
  is included by the main page (index.php).

- The user has clicked on the 'Enter a Call' link displayed by the
  customer problem list page (problem_list.php).  In this case, 
  the $customer_id variable is set to the ID number for the customer,
  and the script will fetch the customer's record from the database.

- The user has clicked on the 'Call Entry' link displayed by the
  staff page (staff.php).  In this case, $customer_id has no value, and 
  the $use_staff_name variable is set to "yes". The script will
  fetch information about the staff member from the database,
  using the PHP global variable $PHP_AUTH_USER. This requires
  that the user can successfully log in (or is already logged in,
  as will typically be the case). If the login is unsuccessful,
  the script exits.

*/

include ("header.php");

set_method_variable_value($_GET, ['use_staff_name', 'customer_id']);

if ($use_staff_name == "yes") {
	// the user is a staff member - use their username in
	// the call entry form. since the db_authenticate()
	// function (defined in /book/functions/basic.php) uses
	// HTTP headers to get the user name and password, this code
	// must be run before any output is sent to the user's browser.
	db_authenticate("staff", "Bricks and Mortar Support");

	// user has successfully logged in as a staff member -
	// get their record from the staff database table.
	fetch_staff($PHP_AUTH_USER);
}

$page_title = $default_page_title.": Call Entry";
include ("start_page.php");

if (!empty($customer_id)) {
	// a customer ID value was submitted - get the customer's
	// contact information from the database.
	//fetch_customer($customer_id);
}

// call the script that actually displays the call entry form.
include ("call_entry_form.php");

include ("end_page.php");
?>
