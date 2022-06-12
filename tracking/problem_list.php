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
Name: problem_list.php
Purpose: This script prints out a list of currently open calls for 
a given customer, including links to an appropriate script for
updating information about each call (problem_status.php for
customers, edit_problem.php for staff members).

It is accessed by the 'List all problems' link displayed by the
print_customer_info.php script. The $customer_id variable is set
to the ID value of a record in the customers database table.

*/

include ("header.php");

$page_title = $default_page_title.": Problem List";
include "start_page.php";
$customer_id = (isset($_GET['customer_id'])) ? $_GET['customer_id'] : 0;

// if the user is logged in, assume they are a staff member and
// link to the staff member call editing page (edit_problem.php).
// otherwise, assume they are a customer and link to the customer
// call editing page (problem_status.php).
$edit_script = empty($PHP_AUTH_USER) ? 
	"problem_status.php" : "edit_problem.php"
;

// if no customer ID is supplied, nothing will be printed out.
// but setting $customer_id to 0 will at least keep the query
// from breaking.
if (empty($customer_id)) $customer_id = 0;

// get a list of open calls for this customer
$query = "select customers.customer_id, customers.firstname, customers.lastname, problems.problem_id, 
	problems.source_id, problems.summary, problems.entered_by, 
	status.status, sources.source, problems.entry_dt as entry_dt, problems.problem_code
	from customers, problems, status, sources 
	where problems.status_id = status.status_id and problems.customer_id = customers.customer_id and customers.customer_id = '$customer_id' 
	and problems.source_id = sources.source_id 
	order by entry_dt desc";
//date_format(problems.entry_dt, '%Y-%c-%e %l:%i %p') was at 'as entry_dt'

// use the display_call_list() function (defined in functions.php)
// to display the list of open calls.
display_call_list($query, "Current Calls", $edit_script);

// print out a link to create a new call for this customer.
print paragraph(anchor_tag("call_entry.php?customer_id=$customer_id", "Enter a Call"));

include "end_page.php";

?>
