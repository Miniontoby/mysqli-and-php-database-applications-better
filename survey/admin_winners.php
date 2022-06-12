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
Name: admin_winners.php
Purpose: This script is used to manage the winners of the weekly prizes.
It displays a list of winners and information about them, including
(if appropriate) links to let an administrator pick a new winner for
a given week, or confirm a winner who has claimed a prize. It also can
send notifications to new winners, and confirmations to confirmed winners.

It is accessed in three circumstances:

- The user has clicked on the 'Update info for previous winners' link
  displayed by the main admin page (admin.php). In this case, the $what
  and $weekdate variables will have no value, and the script will display
  a list of existing winners. If a winner has not claimed the prize
  for a particular week, a link will be displayed allowing the user
  to select a new winner. If the winner has claimed a prize, a link
  is displayed allowing the user to confirm that claim. Winners
  whose claim has been confirmed will be displayed with the dates
  of their claim and its confirmation.

- The user has clicked on the 'Notify Winner' link displayed by
  the winner-selection page (admin_get_winner.php). In this case,
  the $what variable is set to "notify", $weekdate is set to
  the beginning date of a particular week, and $user_id is set
  to the database ID of the record for the winning user. The script
  will send email to the winner and update the winners table for
  that week. The updated list of winners will then be displayed.

- The user has clicked on the 'Confirm' link displayed by this page
  for a winner who has claimed a prize for a particular week. In this
  case, $what is set to "confirm", $weekdate to the starting date for
  the week, and $user_id to the database ID of the winning user.
  The script will send email to the winner confirming their claim,
  and update the winners table to record the confirmation. The updated
  list of winners will then be displayed.

This script will not run unless the user has successfully logged in.

*/

include "header.php";
include "authenticate.php";

$page_title = "Survey Admin: Weekly Winners";
include "start_page.php";

set_method_variable_value($_GET, ['user_id', 'what', 'weekdate']);

if (!empty($user_id))  // if the database ID of a particular user has been supplied, get the user's information from the database.
	fetch_user($user_id);

if ($what == "notify") {
	// the administrator has selected a winner for a particular week. update the database to record that fact, and send email
	// notifying the winner, including a link the winner can use to claim the prize.

	// create a seed the mt_rand() function. do this only once in any script.
        mt_srand ((double) microtime() * 1000000);

	// we need to send a claim code to the winner via email that will be used to identify them when they claim their prize,
	// but we don't want to give a code that hackers could figure out for future weeks. this creates an 8-character alphahumeric string
	// that is very, very random
        $claim_code = substr(md5(uniqid(rand())),0,8);

	//safe_query("delete from winners where weekdate='$weekdate'");
	// using the MySQL 'replace into' command will create a new record for this week if none currently exists; if a record
	// does exist, the claim_dt and confirm_dt fields will be set to null, because no values for them are specified in the command.
	$query = "replace into winners (weekdate, user_id, claim_code, notify_dt) values ('{$weekdate}', {$user_id}, '{$claim_code}', now())";
	$result = safe_query($query);
	if (!$result || mysqli_affected_rows($mylink) == 0)
		die(subtitle("winner insert failed for some reason: $query"));

	// form the URL the winner can use to claim the prize
	$notify_url = regular_url("claim.php?claim_code={$claim_code}");

	// create the body of the notification email message.
	$msgtext = <<<EOQ
Congratulations! You're the lucky winner of our weekly prize drawing
here at Pointless Surveys, Inc.!  All you have to do to claim your
prize is go to this URL:

$notify_url

and click on the button that says "I accept!"

Thanks for your participation.

EOQ;

	// send the notification email to the winner
//	if (mail($email, "You're A Winner!", $msgtext, "From: webmaster@$SERVER_NAME\nReply-To: webmaster@$SERVER_NAME\nX-Mailer: PHP/".phpversion())){
	if (mail($email, "You're A Winner!", $msgtext, "From: tobias@gaarenstroom.net\nReply-To: webmaster@$SERVER_NAME\nX-Mailer: PHP/".phpversion(), " -ftobias@gaarenstroom.net")){
		print subtitle("$name ($email) notified");
	} else {
		print subtitle("$name ($email) not notified");
	}
} elseif ($what == "confirm") {
	// an administrator has confirmed a winner's claim. update the database to reflect this and notify the winner.

	$result = safe_query("update winners set confirm_dt = now() where user_id = {$user_id} and weekdate = '{$weekdate}'");
	if (!$result || mysqli_affected_rows($mylink) == 0) {
		die(subtitle("could not confirm prize for $name ($email)"));
	}

	// get the date of the confirmation as stored in the database by the MySQL now() function in the previous query
	list($confirm_dt) = mysqli_fetch_array(safe_query("select confirm_dt from winners where user_id={$user_id} and weekdate='{$weekdate}'"));

	// create the body of the confirmation email message
	$msgtext = <<<EOQ

Thank you! Your prize claim has been confirmed, and your valuable prize
from Pointless Surveys, Inc. is on its way!

EOQ;

	// send the confirmation message to the winner
	mail($email, "Thank You!", $msgtext, "From: tobias@gaarenstroom.net\nReply-To: webmaster@$SERVER_NAME\nX-Mailer: PHP/".phpversion(), " -ftobias@gaarenstroom.net");

	print subtitle("$name ($email) confirmed on $confirm_dt");
}

// the remainder of the page prints out information on previous winners.

// get winners for all weeks.
$query = "select u.user_id, u.name, u.email, date_format(w.weekdate,'%Y-%m-%d') as weekdate, w.notify_dt, w.claim_dt, w.confirm_dt from users u, winners w where w.user_id = u.user_id order by weekdate";

$i = 0;
$result = safe_query($query);
while ($row = mysqli_fetch_array($result)) {
	if ($i == 0) {
		// we only want to print the table header once, and only if we have at least one winner. so do it for the first row from the result set.
		print subtitle("Past Winners");
		print start_table(array("border"=>1));
		print table_row("<b>Name</b>", "<b>Email</b>", "<b>Week</b>", "<b>Date Notified</b>", "<b>Date Claimed</b>", "<b>Date Confirmed</b>");
	}
	$i++;

        // these blocks determine the contents of the claim_cell.

	// the week's starting date will be used in the URLs created below, so encode it.
	$urlweekdate = rawurlencode($row["weekdate"]);

	if ($row["claim_dt"] == "")
		$claim_cell = table_cell(anchor_tag("admin_get_winner.php?weekdate=$urlweekdate", "Pick a new winner for this week"), array("colspan"=>2));
        	// if there is no claim date, the prize is still open, and by clicking on the link the user can select another winner for this week.
	else {
                // the winner has claimed the prize for this week - display the date of the claim
		$claim_cell = table_cell($row["claim_dt"]);

		if ($row["confirm_dt"] == "")
			$claim_cell .= table_cell(anchor_tag("admin_winners.php?what=confirm&weekdate=$urlweekdate&user_id={$row['user_id']}", "Confirm"));
			// the claim has not yet been confirmed - print out a link to allow the user to confirm it
		else
			$claim_cell .= table_cell($row["confirm_dt"]);
			// the winner's claim has been confirmed - display the date of the confirmation.
	}
	print table_row($row["name"], $row["email"], $row["weekdate"], $row["notify_dt"], $claim_cell);
}
if ($i)
	print end_table();
	// we have at least one winner and so have started an HTML table - close it.

include "admin_end_page.php";

?>
