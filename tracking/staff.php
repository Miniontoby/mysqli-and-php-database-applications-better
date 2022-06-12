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
Name: staff.php
Purpose: This is the main page for members of the support staff.
It will list all unowned calls and their own open calls as links
to the staff call editing page (edit_problem.php), as well as a link for
creating a new call (to call_entry.php).

It is accessed directly at /book/tracking/staff.php, or through the
link 'Bricks & Mortar Problem Tracking' displayed at the top of
edit_problem.php, or the 'Log in to Staff Page' link displayed
by the main admin page (admin.php).

This script will not run unless the user has successfully logged in.

*/

include "header.php";
if(stripos(PHP_OS, 'win') === 0 && strtolower(PHP_OS) != "darwin") {
	include ("win_authenticate.php");
} else {
	staff_authenticate();
}
// get the record from the database for this user
fetch_staff($PHP_AUTH_USER);

$page_title = $default_page_title.": $PHP_AUTH_USER";
include "start_page.php";

// first, get a list of all open unowned calls and display them, in the hopes that the user might grab one.
$query = "select customers.customer_id, customers.firstname, customers.lastname, problems.problem_id, problems.entry_dt as entry_dt, problems.source_id, problems.summary, problems.entered_by, status.status, sources.source, problems.entry_dt as real_entry_dt, problems.problem_code from customers, problems, status, sources where problems.status_id = status.status_id and status.status = 'Opened' and problems.customer_id = customers.customer_id and problems.source_id = sources.source_id order by real_entry_dt desc";
display_call_list($query, "Unowned Calls");

// now get a list of the user's current open calls. include information from the last entry in the history table for each call.
// because MySQL doesn't have subselects, we have to store the date of the last entry for each call in the calls database table first, then join
// to that when getting the list of calls.

// clear out whatever is in the calls table for this user.
safe_query("delete from calls where username = '$staff_name'");

// then fill calls with the last entry info for each open call
safe_query("insert into calls (username, problem_id, entry_dt) select problems.owner, history.problem_id, max(history.entry_dt) as entry_dt from problems, history history where problems.problem_id = history.problem_id and problems.owner = '$staff_name' group by problems.problem_id");

// now get the list of open calls and display it
$query = "select customers.customer_id, customers.firstname, customers.lastname, problems.problem_id, problems.source_id, problems.entered_by, history.entry_dt as entry_dt, history.notes as summary, status.status, sources.source, history.entry_dt as real_entry_dt, problems.problem_code from customers, problems, status, sources, history, calls where problems.status_id = status.status_id and status.status != 'Closed' and problems.customer_id = customers.customer_id and problems.source_id = sources.source_id and problems.problem_id = history.problem_id and problems.owner = calls.username and history.entry_dt = calls.entry_dt and history.problem_id = calls.problem_id and calls.username = '$staff_name' order by real_entry_dt desc";
display_call_list($query, "Open Calls");

// print out a link to allow the user to create a new call
print paragraph(anchor_tag("call_entry.php?use_staff_name=yes","Call Entry"));

include "end_page.php";

?>
