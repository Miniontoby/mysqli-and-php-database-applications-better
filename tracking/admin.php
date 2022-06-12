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
Name: admin.php
Purpose: This script is the main administrative page for the application.
It allows administrators to edit or create staff records.

It is accessed in four circumstances:

- The user has gone directly to this URL. In this case, the $submit
  variable will not have a value. The script will display a list
  of current staff members as links back to this page for editing,
  along with a blank form for creating a new staff record.

- The user has clicked on a link for a particular staff member
  as displayed by this page.  In this case, $submit has no value,
  and the $eusername variable is set to the username of the staff
  member.  Information about the staff member is retrieved from
  the database and displayed in a form for editing. (Note: the
  current password for the staff member is never displayed. It 
  can only be ignored or overwritten.)

- The user has pressed the 'Clear Form' button in the form displayed
  by this page.  In this case, $submit is set to "Clear Form".
  No action is taken, and the script behaves as if the user 
  had come directly to the URL (as described above). This allows
  the user to discard an edit of a staff record.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page. In this case, $submit is set to "Save Changes".
  The script will attempt to save the submitted information about
  a staff member to the database. If the password field is not blank,
  this field in the staff member's record will be updated.

This script will not run unless the user has successfully logged in.
*/

include ("header.php");

// call the db_authenticate() function (defined in /book/functions/basic.php)
// to validate the user name and password against the tracking_admin
// database table.

if(strstr(strtolower(PHP_OS),"win") && strtolower(PHP_OS) != "darwin"){
	include ("win_authenticate.php");
} else{
	db_authenticate("tracking_admin","Secure Area");
}
print "<p><b>Editing as $PHP_AUTH_USER</b></p>\n";

$page_title = $default_page_title.": Administration";
include ("start_page.php");

set_method_variable_value($_POST, ['submit', 'mode', 'wusername', 'wstaff_name', 'wactive', 'wpassword']);
set_method_variable_value($_GET, ['eusername']);
$eusername = (!empty($eusername)) ? $eusername : "";
$wpassword = md5($wpassword);

if ($submit == "Save Changes"){
	// the user has submitted the form with information about a staff member. save it to the database.
	switch ($mode) {
		case "Edit":
			// this is an existing staff member.
			$query = "update staff set staff_name='$wstaff_name', active='$wactive' where username='$wusername'";
			break;
		default:
			// this is a new staff member.
			$query = "insert into staff(username, staff_name, active, password) VALUES('$wusername', '$wstaff_name', '$wactive', '$wpassword')";
	}
	safe_query($query);
	if (!empty($wpassword)){
		// if a password has been submitted, update the staff member's record with it.
		$query = "update staff set password='$wpassword' where username='$wusername'";
		safe_query($query);
	}
}

// display a list of all staff members.
$i = 0;
$result = safe_query("select username, staff_name, active from staff");
global $estaff_name, $eactive;
$estaff_name = (!empty($estaff_name)) ? $estaff_name : '';
$eactive = (!empty($eactive)) ? $eactive : false;

while (list($lusername,$lstaff_name,$lactive) = mysqli_fetch_array($result)) {
	if ($i == 0) {
		// we only want to print out the table header information
		// once, and only if there is at least one staff member.
		// do it when processing the first row in the result set.
		print subtitle("Current Staff");

		print start_table();

		print table_row("<b>Username</b>"
			, "<b>Real Name</b>"
			, "<b>Active?</b>"
		);
	}
	$i++;
	$alabel = $lactive == 1 ? "Yes" : "No";
	print table_row(
		anchor_tag("admin.php?eusername=$lusername",$lusername)
		, $lstaff_name
		, $alabel
	);
	if ($lusername == $eusername) {
		// this staff member username has been submitted for editing
		// - save their information
		$estaff_name = $lstaff_name;
		$eactive = $lactive;
	}
}
if ($i > 0) {
	// at least one staff member exists, so the staff table was begun. close it.
	print end_table();
}

// set the $mode variable to display the action the user may perform,
// editing an existing staff record or creating a new one, depending
// on whether or not a username was submitted to the script.
$mode = empty($eusername) ? "Create" : "Edit";
print subtitle("$mode a Staff Entry");
print start_form("admin.php");

// save the $mode variable in a hidden field, so we know whether this
// is a new record or an update to an existing one.
print hidden_field("mode",$mode);
print start_table();
print_row("Username", text_field("wusername", $eusername, 20, 20));
print_row("Real Name", text_field("wstaff_name", $estaff_name, 50, 50));
print_row("Password", password_field("wpassword", "", 20, 20));
print_row("Active", radio_field("wactive", 1, "Yes", $eactive).radio_field("wactive", 0, "No", $eactive));
print end_table();
print paragraph(submit_field("submit","Save Changes"), submit_field("submit","Clear Form"), reset_field());
print end_form();

// print out a link to the staff page
print paragraph(anchor_tag("staff.php","Staff Page"));

include "end_page.php";

?>
