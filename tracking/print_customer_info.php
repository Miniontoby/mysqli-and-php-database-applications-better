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
Name: print_customer_info.php
Purpose: This script prints out customer contact information.

It is accessed by an include statement from the create_call.php,
edit_problem.php, and problem_status.php scripts.

The script assumes that information about the customer has already
been retrieved from the database, or supplied by a form. It also
assumes that it is called inside an open HTML table, since it
prints out table rows.

*/

// print out a link to the problem list page (problem_list.php)
// to display all open calls for this customer.
print table_row(table_cell("<b>Customer Information</b> - ".anchor_tag("problem_list.php?customer_id=$customer_id", 
	"List all problems"), array("colspan"=>2)));
print_row("Name", $firstname ." ". $lastname);
print_row("Email", anchor_tag("mailto:$email", $email));
?>
