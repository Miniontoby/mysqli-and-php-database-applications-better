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
Name: create_call.php
Purpose: This script receives a form describing a new call, validates the
information in the form, and attempts to write it to the database.

It is accessed in N circumstances:

- The user has pressed the 'Submit Problem Report' in the form displayed
  by the initial call entry page (call_entry.php). In this case, the
  call record is validated. If the validation fails, an error message is
  printed out. If it passes, the script checks the customer's information.
  If $customer_id is not set to a specific customer ID, and multiple
  existing customer records might match the information from the form,
  the existing records are displayed to the user to use, update, or
  ignore. In each of these situations, the problem form is redisplayed
  by including call_entry_form.php. If none of these problems arise,
  the script will write the customer information and call record to the
  database.

- The user has pressed the 'Submit Problem Report' in the form displayed
  by this page, as described above. In this case, the user should have
  corrected any problems with the form (e.g. no email address), and
  made a choice about how to deal with any existing contact data.
  The same tests will be run, just in case. If nothing is unresolved,
  the script will write the call record to the database, and update
  or create the customer record as indicated.

*/

include "header.php";

$page_title = $default_page_title.": Call Creation";
include "start_page.php";

set_method_variable_value($_POST, ["firstname", "lastname", "email", "problem", "summary", "customer_id", "source_id", "override", "use_staff_name", "staff_nane", "entered_by", "source"]);
set_method_variable_value($_GET, ["add_as_new"]);
$merge = $customer_id;

// remove any HTML tags using the cleanup_text() function(defined in /book/functions/basic.php), and any backslashes
// added by PHP using the builtin PHP function stripslashes(). (we're removing them now in case we have to redisplay them
// in the call entry form.)
$summary = stripslashes(cleanup_text($summary));
$problem = stripslashes(cleanup_text($problem));

// the $action variable will be set to reflect what the script should do as it passes through a myriad of tests.
$action = "";

// use the validate_email() function (defined in /functions/CheckEmail.php) to validate the format of the
// email address. (note: this does *not* verify that the email address is a real one, only that it looks like one.)
if (!validate_email($email)) {
	// we have to have either an email address or a phone number to contact the user. if we don't, print out an error.
	print <<<EOQ
<p>
<b>
<font color="red">
Without either a valid email address, we can't contact you
to resolve your problem. Please enter at least one of these items
and submit your problem again. Thank you.
</font>
</b>
</p>
EOQ;

	// set $action to indicate that we had problems with the user's contact information.
	$action = "problems";
} elseif (!empty($customer_id)) {
	// we have a database ID for a specific customer record
	if ($merge == $customer_id) {
		// the user has checked a checkbox field indicating that we should combine the information in the form
		// with the existing record in the customer table.

		// get the existing record.
		$result = safe_query("select * from customers where customer_id = $customer_id");
		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		while(list($field, $value) = each($row)){
			// for each column from the database record
			if ($value != $$field && empty($$field)) {
				// the value from the form ($$field -  i.e. the variable with the same name
				// as the column) is blank, and the current value of the column
				// in the database is not blank. overwrite the form value with the value from the database.
				$$field = $value;
			}
		}

		// set $action to indicate that we should update the customer record, using the information from
		// the form (which has been overwritten when called for above).
		$action = "update";
	} elseif ($override == $customer_id) {
		// the user has checked a checkbox field indicating that all the information in the current database
		// record should be overwritten by the values from the form.

		// set $action to indicate that we should update the customer record using the information from the form.
		$action = "update";
	} else {
		// get the customer's record from the database and set it to global variables, using the
		// fetch_customer() function (defined in functions.php).
		fetch_customer($customer_id);
	}
} elseif ($add_as_new == "yes") {
	// the user has clicked on a radio field indicating that a new customer record should be created.
	// set $action to indicate that we should create a new record. with the information from the form.
	$action = "insert";
} else {
	// either we haven't checked for duplicate customer records yet, or the customer didn't tell us what to do about them.
	// use the find_customer() function (defined in functions.php) to look for any existing customer records which might
	// match the customer described in the form.
	$result = find_customer($email);
	if (!$result || mysqli_num_rows($result) == 0) {
		// either we don't have any contact information, or no record was found matching this one.
		// set $action to indicate that we should go ahead and create a new record.
		$action = "insert";
	} else {
		if (mysqli_num_rows($result) == 1) {
			// we found exactly one record which might match the form.

			// get that record from the database.
			$row = mysqli_fetch_array($result, MYSQLI_ASSOC);

			// preliminarily, set $customer_id to the ID of the database record.
			$customer_id = $row["customer_id"];

			// walk through each column of the database record.
			foreach($array as $i => $value) {
  				foreach($value as $field) {
					if ($value != $$field && !empty($$field)){
						// the information from the form doesn't match the database, and the form field isn't blank.
						// there's a conflict between the form and the database - zero out $customer_id and break out of this loop.
						print subtitle("$field: $value != ".$$field);
						$customer_id = 0;
						break;
					}
				}
			}
		}

		// rewind the database result set to the beginning
		mysqli_data_seek($result,0);

		if (!$customer_id) {
			// if $customer_id is 0, then either we found multiple possible matches, or one match
			// that conflicts with the information from the form.

			// call the present_dups() function (defined in functions.php) to display the possibly matching records from the
			// database and ask the user what to do about them.
			present_dups($result);

			// set $action to indicate that we need to redisplay the call entry form.
			$action = "problems";
		} else {
			// if $customer_id has a value, we found only one matching record in the database, and it had
			// no conflicts with the form. use the database information with this call.

			$row = mysqli_fetch_array($result);

			// walk through each column of the database record, and set the corresponding variable to the column's value.
			foreach($array as $i => $value) {
  				foreach($value as $field) {
					$$field = $value;
				}
			}
		}
	}
}

if ($action == "problems") {
	// redisplay the call entry form and exit.
	include "call_entry_form.php";
	include "end_page.php";
	exit;
} elseif ($action == "insert") {
	// create a new customer record
	$cquery = "INSERT INTO customers (firstname, lastname, email) VALUES('$firstname', '$lastname', '$email')";
	safe_query($cquery);
	$customer_id = mysqli_insert_id($mylink);
} elseif ($action == "update") {
	// update an existing customer record
	$cquery = "update customers set firstname = '$firstname', lastname = '$lastname', email = '$email' where customer_id = '$customer_id'";
	safe_query($cquery);
}

// use the builtin PHP function addslashes() to escape any single quotes in the problem summary or description.
$qsummary = addslashes($summary);
$qproblem = addslashes($problem);

// get the status_id for the 'Opened' status
$result = safe_query("select status_id from status where status = 'Opened'");
list($status_id) = mysqli_fetch_array($result);

if (empty($source_id)){
	// if we don't have a specific ID value for the original source of this call, set $source_id to the ID value for "web"
	// (i.e. the customer entered it themselves).
	$result = safe_query("select source_id from sources where source = 'web'");
	list($source_id) = mysqli_fetch_array($result);
}

// use the create_problem_code() function to get a random key
// to publicly identify this record
$problem_code = create_problem_code();

// create a new call record
$pquery = "insert into problems (customer_id, summary, problem, status_id, entered_by, source_id, entry_dt, problem_code) values($customer_id, '$qsummary', '$qproblem', $status_id, 'customer', $source_id, now(), '$problem_code')";
safe_query($pquery);

// get the ID value of the new record in the calls table (automatically assigned by MySQL).
$problem_id = mysqli_insert_id($mylink);

// update the status of the problem in the database, and send a notification to the customer if we have an email address,
// using the status_change() function (defined in functions.php).
if (status_change($problem_id,$status_id))
	echo "Successfull!<br>";
else
	echo "Something went wrong!<br>";

// confirm the call entry by displaying the customer's information and the call description.
print start_table();
include "print_customer_info.php";
print table_row(table_cell("&nbsp;",array("colspan"=>2)));
include "print_problem_info.php";
print end_table();
include "end_page.php";

?>
