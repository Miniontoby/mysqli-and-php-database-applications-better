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
Name: admin_block.php
Purpose: Allows administrator to block access to the site based on the
global Apache variable $REMOTE_HOST. This isn't a very effective way to
block people. You're much better off coming up with a login system. It's
provided here for an example.

It is accessed in three circumstances:

- The user has clicked on the 'Block/unblock domains' link on the main admin
  page (admin.php), or on the 'Return to Domain List' link displayed by
  this page when editing a specific domain. In this case, the $submit and
  $domain variables will not have a value, and the script will present a list
  of currently and previously blocked domains, each displayed as a link back
  to this page for editing, along with a blank form for entering a new domain
  to be blocked.

- The user has clicked on a link to this page for a specific domain,
  as described abvove. In this case, the $submit variable will not have a
  value, and the $domain variable will be set to the specific domain name.
  The script will display a form containing information about the domain.

- The user has pressed the 'Save Changes' button in the form displayed by
  this page.  In this case, the $submit variable is set to "Save Changes",
  and if this is not a new entry, the $old_domain variable will be set to
  the name of the domain as it currently exists in the database.  The script
  will attempt to update the database with the information submitted. If the
  attempt fails, an error message will be printed out and the script will exit.
  Otherwise, the $domain variable will be set to an empty string, causing
  the script to display its default case.

- The user has pressed the 'Unblock Domain' button in the form displayed by
  this page.  In this case, the $submit variable is set to "Unblock Domain",
  and the $old_domain variable will be set to the name of the domain to
  be unblocked.  The script will attempt to update the record for this
  domain in the database, marking it as unblocked by setting the release_dt
  field to the current date & time. It will then set the $domain variable
  to an empty string, causing the script to display its default case.

This script will not run unless the user has successfully logged in.

*/

include "header.php";
include "authenticate.php";

$page_title = "Survey Admin: Block Domains";
include "start_page.php";

set_method_variable_value($_POST, ['submit', 'old_domain', 'domain', 'notes']);
set_method_variable_value($_GET, ['what', 'domain']);

if ($submit == "Save Changes") {
	$notes = cleanup_text($notes);

	// $old_domain is the value of the domain field currently stored in the blocked_domains database table (if any).
	if (empty($old_domain))
		$query = "insert into blocked_domains (domain, block_by, block_dt, notes) values ('$domain','$PHP_AUTH_USER',now(),'$notes')";
		// if $old_domain is empty, it means there is no current row for this domain in blocked_domains. create one.
	else
		$query = "update blocked_domains set domain='$domain', notes = '$notes' where domain = '$old_domain'";

	safe_query($query);
	$num_rows = mysqli_affected_rows($mylink);
	if (empty($num_rows)) {
		// if we had had any syntactical error in the query, the safe_query() function (defined in /book/functions/db.php)
		// would have already displayed the error and exited. so if no rows were affected by the update or insert,
		// something more unusual must have gone wrong. display the query attempted for further testing and exit the script.
		die(subtitle("Error! Query failed ($query)."));
	} else
		echo "Successfull!<br>";
} elseif ($submit == "Unblock Domain" && !empty($old_domain)) {
	// we mark the domain as unblocked rather than just deleting the record to maintain a historical record.
	$query = "update blocked_domains set release_dt = now() where domain = '$old_domain'";
	safe_query($query);
	print subtitle("Unblocked domain $old_domain")."<hr>\n";
}

// blank out domain to return to list of domains
if (!empty($submit)) $domain = "";
if (empty($domain)) {
	// if not asked to display informatin about a specific domain, display a list of currently and previously blocked domains
	$result = safe_query("select domain, block_by, block_dt, release_dt, notes from blocked_domains");
	if ($result) {
		print subtitle("Currently Blocked Domains");
		print start_table(array("border"=>1,"width"=>"100%"));
		print table_row("<b>Domain</b>", "<b>Blocked By</b>", "<b>Date Blocked</b>", "<b>Date Released</b>", "<b>Notes</b>");
		while (list($dname,$dby,$dblock,$drls,$dnotes) = mysqli_fetch_array($result)){
			print table_row(anchor_tag("admin_block.php?what=edit&domain=" . rawurlencode($dname), $dname),$dby,$dblock,$drls,$dnotes);
		}
		print end_table();
		print "<hr>\n";
	}

	// set the title of the form to indicate the action the user can perform
	$bform_title = "Block A New Domain";
} else {
	// get information about a specific domain
	$result = safe_query("select block_by, block_dt, release_dt, notes, modify_dt from blocked_domains where domain = '$domain'");
	list($block_by, $block_dt, $release_dt, $notes, $modify_dt) = mysqli_fetch_row($result);

	// set the title of the form to indicate the action the user can perform
	$bform_title = "Update A Blocked Domain";
}

print subtitle($bform_title);
print start_form("admin_block.php");
print paragraph("<b>Domain:</b>", text_field("domain",$domain,60));
if (!empty($domain)){
	print paragraph("<b>Blocked by:</b> $block_by <br>", "<b>Date blocked:</b> $block_dt <br>", "<b>Date released:</b> $release_dt <br>"
		, "<b>Last Modified:</b> $modify_dt <br>", hidden_field("old_domain",$domain)
	);
}
print paragraph("<b>Notes:</b><br>", textarea_field("notes",$notes,60,5));
print paragraph(submit_field("submit", "Save Changes"), (empty($domain) ? "" : submit_field("submit", "Unblock Domain")), reset_field());
if (!empty($domain))
	print paragraph(anchor_tag("admin_block.php","Return to Domain List"));

print end_form();

include "admin_end_page.php";

?>
