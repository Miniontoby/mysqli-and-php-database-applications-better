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
Name: edit_problem.php
Purpose: This script allows a staff member to update information about a call.
It displays the customer's contact information, the original problem
description, and a form to allow the user to change the status of
the call and enter notes about the call's progress.

It is accessed in two circumstances:

- The user has clicked on a link displayed by the staff page (staff.php).
  In this case, the $submit variable will not have a value, and the 
  $problem_id variable will be set to the ID of a specific record 
  in the calls database table.  The script will display information from
  that record in a form for editing.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page. In this case, the $submit variable is set to "Save Changes",
  and the script will attempt to write the information from the form
  to the database.

This script will not run unless the user has successfully logged in.
*/

include "header.php";
if(strstr(strtolower(PHP_OS),"win") && strtolower(PHP_OS) != "darwin") {
	include "win_authenticate.php";
} else{
	db_authenticate("staff", "Bricks and Mortar Support");
}
$page_title = anchor_tag("staff.php",$default_page_title).": Edit Problem";
include "start_page.php";

set_method_variable_value($_GET, ['problem_id']);
set_method_variable_value($_POST, ['submit', 'status', 'notes', 'status_id', 'status_idnew']);

$problem_query = safe_query("select problems.problem_code, customers.customer_id, status.status_id from problems, customers, status where problem_id=$problem_id");
$problem_code_array = mysqli_fetch_array($problem_query);
$problem_code = $problem_code_array['problem_code'];
$customer_id = $problem_code_array['customer_id'];
$status_id = $problem_code_array['status_id'];

fetch_problem($problem_id,$problem_code);
fetch_customer($customer_id);

// get information about the user from the staff table
fetch_staff($PHP_AUTH_USER);

if ($submit == "Save Changes") {
	$result = safe_query("select entry_type_id from entry_types where entry_type='public'");
	list($entry_type_id) = mysqli_fetch_array($result);

	// the user has changed the status of the call - use the status_change() function (defined in functions.php) to log this change.
	if ($status_id != $old_status_id) status_change($problem_id, $status_idnew, $old_status_id, $staff_name);

	// update the call record
	safe_query("update problems set status_id = '$status_idnew', owner = '$staff_name' where problem_id = '$problem_id'");

	// add a note to the history for this call
	if (history_entry($problem_id,$entry_type_id,$staff_name,'staff',$notes))
		echo "Success!<br>";
	else
		echo "Something went wrong!<br>";
}

// get information about the customer, the call, its source, and its current status from the database for display.
fetch_record("sources", "source_id", $source_id);
fetch_record("status", "status_id", $status_id);
print start_table();

// print out contact information for the customer
include ("print_customer_info.php");
print table_row(table_cell("&nbsp;",array("colspan"=>2)));

// print out the original problem description
include ("print_problem_info.php");
print end_table();

// print out the form for updating the call's status and history
include ("update_problem_form.php");

// print out the call's current history
include ("print_problem_history.php");

include ("end_page.php");

?>
