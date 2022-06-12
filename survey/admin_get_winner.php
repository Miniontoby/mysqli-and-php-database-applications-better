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
Application: Survey
Described in: Chapter 9
Name: admin_get_winner.php
Purpose: This script will select a winner from the entries for a particular
week, and display a link to a script that will record the winning entry
in the database and notify the winner (admin_winners.php).  If no week is
specified, the current week is used by default. The script will also
display a list of previous weeks in which entries were made, as links
back to this page for the particular week.

An entry must include a name, a semi-valid looking email address, and
values for age and country to qualify.

The script is accessed in two circumstances:

- The user has clicked on the 'Get a winner for weekly prize' link
  displayed on the main admin page (admin.php). In this case, the
  $weekdate variable will not have a value, and the script will
  select a winning entry for the current week (if any).

- The user has clicked on a link to this page for a given week as displayed
  by this script, or on a 'Pick a new winner for this week' link displayed
  by the admin_winners.php script. In this case, the $weekdate variable
  is set to a specific week, and the script will select a winning entry
  for that week.

This script will not run unless the user has successfully logged in.

*/

include "header.php";
include "authenticate.php";

$page_title = "Survey Admin: Weekly Random Drawing";
include "start_page.php";

set_method_variable_value($_GET, ['weekdate']);

// get SQL syntax to determine the date of the beginning of the week in
// which the date value in $weekdate falls, from the weekstart() function
// (defined in header.php). a week is considered to start on Sunday.
$qweekdt = weekstart($weekdate);
list($thisweek) = mysqli_fetch_array(safe_query("select $qweekdt"));

print subtitle("Draw a winner for the week of $thisweek");

// get a list of qualifying entries for the given week.
$query = "select name, email, user_id from users where week(create_dt) = week('$thisweek') and year(create_dt) = year('$thisweek') and name is not null and name != '' and email is not null and email != '' and email like '%@%.%' and age > 0 and country is not null and country != ''";

$result = safe_query($query);
$tot = mysqli_num_rows($result);
if ($tot == 0) print subtitle("There were no entries for the week of $thisweek.");
else {
	if ($tot == 1) $winner = 0; // if there's only one entry, they win.
	else {
		// seed random number generator.
		// (do this only once in a script.)
                mt_srand((double)microtime()*1000000);

                // pick a winner from the result set by picking a random
		// row number from the result set, starting at the first row (0).
                $winner = mt_rand(0,$tot-1);
	}

        // move to the winner's row and grab the information.
        mysqli_data_seek($result, $winner);
        list($name, $email, $user_id) = mysqli_fetch_array($result);

	// we'll be including the week date in the query string, so
	// encode it
	$urlthisweek = rawurlencode($thisweek);

	print paragraph("<b>$name</b> $email ", "<b><font color=red>WINNER!</font></b> "
		,anchor_tag("admin_winners.php?weekdate=$urlthisweek&what=notify&user_id=$user_id", "Notify Winner")
	);
}

print <<<EOQ
<p>
<b>Past Weeks:</b>
<br>
EOQ;

// get SQL syntax to determine the starting date for entries based on
// the value of the create_dt field from the weekstart() function.
$pastwkqry = weekstart("create_dt");

// print out a list of previous weeks when entries have been made
$query = "select distinct $pastwkqry as pastweek from users order by pastweek";
$result = safe_query($query);
while (list($pastweek) = mysqli_fetch_array($result)) {
	$urlweek = rawurlencode($pastweek);
	print anchor_tag("admin_get_winner.php?weekdate=$urlweek",$pastweek) . "<br>\n";
}

print "</p>\n";

include "admin_end_page.php";

?>
