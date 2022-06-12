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
Name: call_entry_form.php
Purpose: This script displays a form for creating a new call record.
The form is submitted to the call creation script (create_call.php).

It is accessed in two circumstances:

- It has been included by the call_entry.php script. In this case,
  blank problem description fields are displayed for creating a new
  call. The customer contact fields will be either blank or filled
  in with a specific customer's information if a customer ID value
  was passed in to call_entry.php. If the $use_staff_name variable
  is set to "yes", call_entry.php will have retrieved the staff
  member's username, and it will be used in the form.

- The user has pressed the 'Submit Problem Report' in the form
  displayed by this script, submitting the form to create_call.php,
  but there was some problem with the data. In this case, an error
  message will have been printed out, and this script will be
  included to allow the user to correct the problem and resubmit
  the form.

*/
global $in_form;
set_method_variable_value($_POST, ['firstname', 'lastname', 'email', 'address', 'address2', 'city', 'state', 'zip', 'zip4', 'day_start', 'day_end', 'day_area', 'day_prefix', 'day_suffix','day_ext', 'eve_start', 'eve_end', 'eve_area', 'eve_prefix', 'eve_suffix', 'eve_ext', 'username', 'summary', 'problem', 'description']);

if (!$in_form){
	// if the user has submitted the form once and existing contact information was found for the customer,
	// the present_dups() function (defined in functions.php) will have already started the form, in order to
	// display the contact records to the user. in this case, the function will set the global variable $in_form to 1.
	// if $in_form is not set, begin the form here.
	print start_form("create_call.php");
}

print start_table();

// print out the customer's contact information.
print table_row(table_cell("<b>Customer Information</b>",array("colspan"=>2)));
print_row("First Name", text_field("firstname","$firstname",40));
print_row("Last Name", text_field("lastname","$lastname",40));
print_row("Email Address", text_field("email","$email",40));
print_row("Street Address", text_field("address","$address",40));
print_row("", text_field("address2","$address2",40, 40));
print_row("City", text_field("city","$city",40, 40));
print_row("State/Zip", text_field("state","$state",2, 2) . "&nbsp;" . text_field("zip", "$zip", 5, 5) . "-" . text_field("zip4", "$zip4", 4, 4));

// by default, daytime phone numbers cover the hours of 9 AM to 5 PM.
if (empty($day_start)) $day_start = "9:00 AM";
if (empty($day_end)) $day_end = "5:00 PM";

print_row("Daytime Phone", "("
	.text_field("day_area","$day_area",3,3)
	.") "
	.text_field("day_prefix","$day_prefix",3,3)
	.text_field("day_suffix","$day_suffix",4,4)
	."&nbsp;"
	."<b>Ext:</b>\n"
	.text_field("day_ext","$day_ext",5,5)
	."&nbsp;"
	."<b>Hours:</b>\n"
	.text_field("day_start","$day_start",8,8)
	.text_field("day_end","$day_end",8,8)
);

// by default, evening phone numbers cover the hours of 5 PM to 8 PM.
if (empty($eve_start)) $eve_start = "5:00 PM";
if (empty($eve_end)) $eve_end = "8:00 PM";

print_row("Evening Phone", "("
	.text_field("eve_area","$eve_area",3,3)
	.") "
	.text_field("eve_prefix","$eve_prefix",3,3)
	.text_field("eve_suffix","$eve_suffix",4,4)
	."&nbsp;"
	."<b>Ext:</b>\n"
	.text_field("eve_ext","$eve_ext",5,5)
	."&nbsp;"
	."<b>Hours:</b>\n"
	.text_field("eve_start","5:00 PM",8,8)
	.text_field("eve_end","8:00 PM",8,8)
);

// spacer row to separate the two main areas of the form - we have to use a blank space (&nbsp;) to fill out the table cell, or it won't show up (much).
print table_row(table_cell("&nbsp;",array("colspan"=>2)));

// print out fields for describing the problem.
print table_row(table_cell("<b>Problem Description</b>",array("colspan"=>2)));

if (!empty($use_staff_name)) {
	// if a staff member is entering a problem record, record the fact in hidden fields.
	print_row("Entered by", $username . hidden_field("entered_by", "$username") . hidden_field("use_staff_name", "$use_staff_name"));

	// allow the staff member to indicate the original source of the problem report.
	print_row("Source", db_select_field("source_id", "sources", "source_id", "source"));
}

print_row("Brief summary of problem", textarea_field("summary","$summary", 40, 2));
print_row("Complete Problem Description", textarea_field("problem","$problem", 40, 15));
print end_table();
print paragraph(submit_field("submit","Submit Problem Report"), reset_field());
print end_form();

?>
