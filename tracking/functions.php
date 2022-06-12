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
Name: functions.php
Purpose: This script defines functions used by this application.

It is accessed by an include statement in header.php.

*/

// void staff_authenticate (void)

// This function uses the db_authenticate() function (defined in /book/functions/basic.php) to validate a username
// and password against the staff database table. Because db_authenticate() uses HTTP headers to obtain the
// username and password, this function must be called before any output has been sent to the user's browser - even a space
// or blank line.  It will only work if PHP is running as an Apache module.  For more information about PHP authentication,
// see the authenticate.php script in the Guestbook2K example.

function staff_authenticate() {
	db_authenticate("staff", "Bricks and Mortar Support");
}


// void print_row ([string label [, mixed what]])

// This function is just a shortcut for using the table_row() function (defined in /book/functions/table.php). If the first
// argument is not blank, it is passed as a cell value to table_row() followed by a colong and set inside bold (<b>) tags.
// Otherwise an empty string is passed instead. The second argument is then passed along as received.

function print_row ($label="",$what="") {
	$label = empty($label) ? "" : "<b>$label:</b>";
	print table_row($label,$what);
}


// int fetch_staff ([string username])

// This function uses the fetch_record() function (defined in /book/functions/db.php) to get the record for the staff
// member whose username is passed in as the argument, and create global variables corresponding to the fields of that record.

function fetch_staff ($username = "") {
	$result = fetch_record("staff", "username", $username);
	return $result;
}


// int fetch_customer ([int customer_id])

// This function uses fetch_record() to get the record for a particular customer, as identified by the argument, and
// set the values from the record as global variabls.

function fetch_customer ($customer_id = "") {
	$result = fetch_record("customers", "customer_id", $customer_id);
	return $result;
}


// int fetch_problem ([int problem_id, [string problem_code]])

// This function retrieves information about a specific record in the calls database table, as identified by the arguments, along
// with the source and current status of the call, and then sets those values as global variables.

function fetch_problem ($problem_id = "", $problem_code = ""){
	$query = "select problems.*, status.status, sources.source from problems, status, sources where problems.status_id = status.status_id and problems.source_id = sources.source_id";
	if (!empty($problem_id)) $query .= " and problems.problem_id = '$problem_id' ";
	else $query .= " and problems.problem_code = '$problem_code' ";

	$result = safe_query($query);
	if (!$result) die("no such problem: <pre>$query</pre>");
	set_result_variables($result);
	return $result;
}


// int find_customer ([string email [, string daytime_areacode [, string daytime_prefix [, string daytime_suffix [, string evening_areacode [, string evening_prefix [, string evening_prefix]]]]]]])

// This function looks for records in the customers database table
// which match the values passed in as arguments.  If no values are
// passed in the function returns FALSE. Otherwise it runs a query
// against the customers table and returns the result.

function find_customer($email=""){
	$where = "";
	$sep = "";
	if ($email != "") $where .= "$sep email = '$email'";
	if ($where == "") return FALSE; // nothing to look for

	// run a query with the constructed qualification and return the result
	$query = "select * from customers where $where order by customer_id";
	$result = safe_query($query);
	return $result;
}


// void present_dups ([int result set identifier])

// This function displays possible matching customer records
// in a form and offers the user several options for dealing
// with them.

function present_dups ($result) {
	// we have to start the call entry form inside the function - use a global variable to indicate that this was done.
	global $in_form;
	$in_form = 1;

	// start the form
	print start_form("create_call.php");
	print paragraph("<b>We may have found you in our database. Please let us know what you would like to do:</b>");
	print start_table();

	// for each customer record in the result set
	while ($row = mysqli_fetch_array($result)) {
		// print out the ID value for the record in a radio field, allowing the user to choose only one if more than one is displayed.
		print table_row(radio_field("customer_id", $row["customer_id"], "<b>Use this row</b>"), "<b>Record #{$row['customer_id']}</b>");

		// print out the name & address information from this record
		print table_row("","{$row['firstname']} {$row['lastname']}");
		if (!empty($row["email"])) print table_row("",$row["email"]);
		if (!empty($row["summary"])) print table_row("",$row["summary"]);

		// print out a checkbox field allowing the user to indicate that this record should be overwritten
		// with the information from the form.
		print table_row("", checkbox_field("override", $row["customer_id"],
			"<b>Override this entry with the new information in the form below.</b>")
		);

		// print out a checkbox field allowing the user to indicate that this record should be merged
		// with the information from the form and the result written back to the database.
		print table_row("", checkbox_field("merge", $row["customer_id"]
			, "<b>Merge this entry with the new information in the form below.</b>")
		);
	}
	print end_table();

	// print out a final radio field indicating that, rather than using any of the records found in the database, a new record should be created.
	print paragraph(radio_field("add_as_new", "yes", "Create a new record with the information in the form below."));
}


// int history_entry ([int problem_id [, int entry_type_id [, string entered_by [, string source [, string notes]]]]])

// This function makes an entry into the history database table for
// the call identified by the first argument. If no ID for a call is
// passed in, the function returns FALSE. The second argument identifies
// the type of entry (corresponding to the entry types 'public' or 'private').
// The third argument is either the username of a staff member or
// the string "customer". The fourth argument identifies the source
// of the entry (usually "web"). The fifth argument is a string describing
// exactly what it is that happened that's worth recording.

function history_entry($problem_id="",$entry_type_id="",$entered_by="",$source="",$notes=""){
	global $mylink;
	if (empty($problem_id)) return FALSE;
	if (empty($entered_by)) $entered_by = "customer";

	// create a record in the history table, getting the ID value of the source from the sources table.
	$quickquery = "select source_id from sources where source = '$source'"; $quickresult = safe_query($quickquery); $source_get = mysqli_fetch_array($quickresult); $source_id = $source_get['source_id'];
	$query = "insert into history(problem_id,entry_type_id,entered_by,source_id,notes) values('$problem_id', '$entry_type_id','$entered_by', '$source_id', '$notes')";
	$result = safe_query($query);
	if ($result) {
		// get the ID value of the new history record (automatically assigned by MySQL).
		$entry_id = mysqli_insert_id($mylink);

		// get the email address of the customer who opened this call if this was a public history entry, and if the email address is not empty
		$cquery = "select customers.email, problems.problem_code from problems, customers, history, entry_types where history.entry_id = '$entry_type_id' and entry_types.entry_type_id = history.entry_type_id and entry_types.entry_type = 'public' and history.problem_id = problems.problem_id and problems.customer_id = customers.customer_id";
		$cresult = safe_query($cquery);
		if ($cresult && mysqli_num_rows($cresult)) {
			// we have a valid email address - use it to notify the customer that the call record has been updated.
			list($email,$problem_code) = mysqli_fetch_array($cresult);
			$mailed = notify_customer($problem_id,$email,$notes,$problem_code);
			echo $mailed;
		} else return false;
	}

	// return the result of the creation of the new history record
	return $result;
}


// void status_change ([int problem_id [, int new_status_id [, int old_status_id [, string entered_by]]]])

// This function will make a history entry for a call, as identified by
// the first argument, if the new status of the call is different from
// its old status, as identified by the second and third arguments.
// The fourth argument is either the username of the staff member
// who changed the call's status, or the string "customer" if the
// argument is not passed in or is empty.

function status_change($problem_id="",$new_status_id="",$old_status_id="", $entered_by=""){
	if (empty($problem_id) || empty($new_status_id)	|| $old_status_id == $new_status_id) return;
	if (empty($entered_by)) $entered_by = "customer";

	// get the ID of the entry_type 'public', and construct a string containing the new status value and either
	// the real name of the staff member who made the change, or the value of $entered_by if no matching staff
	// member is found. for example, if the staff member Joe Blow closes a call, the notes field will be set to
	// "Status set to Closed by Joe Blow". if a customer re-opens a call, notes will be set to
	// "Status set to Re-opened by customer".

	// all of this depends on the value in $new_status_id being a valid ID of a record in the status table.
	$query = "select entry_types.entry_type_id, concat('Status set to ', status.status, ' by ', ifnull(staff.staff_name,'$entered_by')) as notes from entry_types, status left join staff on staff.username = '$entered_by' where entry_types.entry_type = 'public' and status.status_id = '$new_status_id'";
	$result = safe_query($query);
	if ($result) {
		// $new_status_id is a valid status ID - use the history_entry() to make an entry in the history table
		// recording the status change, and send email notifiying the user.
		list($entry_type_id, $notes) = mysqli_fetch_array($result);
		return history_entry($problem_id, $entry_type_id, $entered_by, 'program', $notes);
	}
	return false;
}


// boolean notify_customer ([int problem_id [, string email [, string notes [, string problem_code]]])

// This function sends information about the call identified by the first
// argument to the email address given in the second argument. The text
// of the message comes from the third argument, followed by a URL
// allowing the customer to check on the current status of the call.
// It returns the result of a call to the PHP function mail().

function notify_customer ($problem_id="", $email="", $notes="", $problem_code=""){
	// the Apache global variable $SERVER_NAME is the name of the server we're running on, minus any port number.
	global $SERVER_NAME;

	// remove any HTML tags and backslashes from $notes.
	$notes = stripslashes(cleanup_text($notes));

	if (empty($problem_code)) {
		$result = safe_query("select problem_code from problems where problem_id = $problem_id");
		$problem_code = mysqli_result($result,0);
		if (empty($problem_code)) {
			$problem_code = create_problem_code();
			safe_query("update problems set problem_code = '$problem_code' where problem_id = $problem_id");
		}
	}

	// build an absolute URL calling the problem_status.php page to check on this problem
	$problem_url = regular_url("problem_status.php?problem_code=$problem_code");

	// set the body of the email
	$msgtext = <<<EOQ

Problem Update:

$notes

You can check the current status of this problem at

$problem_url

Thanks for your patience.

EOQ;

	// send the email
	return mail($email, "Problem Update", $msgtext);
}


// void display_call_list ([string query [, string subtitle [, string script]]])

// This function executes the query given in the first argument
// to get a list of calls. It then displays them in an HTML table,
// as links to the script given in the third argument. If no query
// is passed in, or the query fails, the function returns without
// printing out anything.

function display_call_list ($query="",$subtitle="Call List", $script="edit_problem.php") {
	if ($query == "") return;
	$result = safe_query($query);
	if (!$result) return;

	$calls = 0;
	while ($row = mysqli_fetch_array($result)) {
		if ($calls == 0) {
			// we want to print out the table header only once, and only if there is at least one row -
			// do it when processing the first row of the result set.
			print subtitle($subtitle);
			print start_table();
			print table_row("<b>Problem #</b>", "<b>Date</b>", "<b>Customer</b>", "<b>Problem</b>", "<b>Source</b>", "<b>Status</b>");
		}
		$calls++;

		// print out information about the call, including a link to the given script for updating its status and history.
		print table_row($row["problem_id"], $row["entry_dt"], anchor_tag($script."?problem_id=".$row["problem_id"]
			, $row["firstname"]." ".$row["lastname"]), $row["summary"], $row["source"], $row["status"]);
	}
	if ($calls > 0)
		print end_table();
		// there was at least one call, so the table was opened - close it.
}

// string create_problem_code (void)

// This function creates a problem code that we can use to send to the customer
// so they can check on their call, but which is obscure enough
// to prevent someone from looking at other calls by guessing
// at the numbers. It creates an 8-character alphahumeric string
// that is very, very random.

function create_problem_code() {
	return substr(md5(uniqid(rand())),0,8);
}

?>
