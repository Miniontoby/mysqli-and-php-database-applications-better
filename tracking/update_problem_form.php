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
Name: update_problem_form.php
Purpose: This script prints out a form for updating the status
and history of a call.

It is accessed in two circumstances:

- It has been included by the customer call editing page (problem_status.php).
  In this case, the $staff_name variable will not have a value, and only
  a field for making an entry in the history table will be displayed.

- It has been included by the staff call editing page (edit_problem.php). 
  In this case, the $staff_name variable is set to the name of the staff
  member currently editing the call. The script will display a form that
  allows the user to change the status of the call, and make either 
  private or public history entries.

*/

print start_form();
print hidden_field("problem_id", $problem_id);
print hidden_field("customer_id", $customer_id);
print hidden_field("old_status_id", $status_id);

print start_table();

print table_row(table_cell("<b>Update Problem</b>",array("colspan"=>2)));

if (!empty($staff_name))
{
	// the user is a staff member 

	// display the call status as an HTML select field, allowing 
	// the user to change the status.
	print_row("Status", db_select_field("status_idnew", "status", "status_id", "status", "status", "In Progress"));
	// display the entry_type_id field as a radio field, allowing the 
	// user to choose between the 'public' and 'private' entry types.
	print_row("Entry Type", db_radio_field("entry_type_id", "entry_types", "entry_type_id", "entry_type", "entry_type", "private"));
}
else
{
	// the user is a customer

	// print out the current status of the call in hidden fields.
	print_row("Status", $status.hidden_field("status",$status).hidden_field("status_id",$status_id));
}

// print out a notes field for entry into the history table for this call
print_row("Notes", textarea_field("notes","",60,5));

print end_table();

print paragraph(submit_field("submit","Save Changes"), reset_field());

print end_form();

?>
