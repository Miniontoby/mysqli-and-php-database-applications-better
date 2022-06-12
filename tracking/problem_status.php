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
Name: problem_status.php
Purpose: This is the customer call editing page. The script displays
information about a call in a form suitable for a customer, and
allows the customer to enter a note in the history table.

It is accessed in two circumstances:

- The user has either gone directly to a URL included in an email message 
  from a staff member about a change to the status of the call, or by clicking 
  on a link displayed by the problem list page (problem_list.php). In either 
  case, the $submit variable has no value, and the $problem_id variable is set 
  to the ID of a specific record in the calls database table.  The script 
  retrieves information about that call and the customer who opened it. 
  It displays this information, along with a blank form for creating a 
  history entry.

- The user has pressed the 'Save Changes' in the form displayed by this page.
  In this case, the $submit variable is set to "Save Changes". The script
  creates an entry in the history table with the information submitted
  from the form. If the problem is currently closed, it will be re-opened.

*/

include "header.php";

$page_title = $default_page_title.": Problem Status";
include "start_page.php";

set_method_variable_value($_POST, ['submit', 'status', 'notes', 'status_id']);
set_method_variable_value($_GET, ['problem_id']);

$problem_query = safe_query("select problems.problem_code, customers.customer_id, status.status_id from problems, customers, status where problem_id=$problem_id");
$problem_code_array = mysqli_fetch_array($problem_query);
$problem_code = $problem_code_array['problem_code'];
$customer_id = $problem_code_array['customer_id'];
$status_id = $problem_code_array['status_id'];

if ($submit == "Save Changes")
{
	// since this form is used by the customer, any history entry
	// it creates is 'public'. get the ID of this entry type.
	$result = safe_query("select entry_type_id from entry_types where entry_type='public'");
	list($entry_type_id) = mysqli_fetch_array($result);

	if ($status == "Closed")
	{
		// if the call is currently closed, a note from the customer
		// should reset the status to "Re-opened". get the ID of
		// this status and record the status change.
		$result = safe_query("select status_id from status where status = 'Re-opened'");
		list($new_status_id) = mysqli_fetch_array($result);
		status_change($problem_id, $new_status_id, $status_id, "customer");
		safe_query("update problems set status_id = '$new_status_id' where problem_id = '$problem_id'");
	}

	// create an entry in the history table with the information
	// submitted from the form
	history_entry($problem_id,$entry_type_id,$staff_name,'web',$notes);
}

// get information from the database about the call
fetch_problem($problem_id,$problem_code);

// the call information will have included the ID of the customer who
// opened the call. get information about the customer.
fetch_customer($customer_id);

print start_table();

// display the customer contact information
include ("print_customer_info.php");

print table_row("&nbsp;");

// display the original problem description
include "print_problem_info.php";

print end_table();

// display a form for creating a new history entry for the call
include "update_problem_form.php";

// display the current history of the call
include "print_problem_history.php";

include "end_page.php";

?>
