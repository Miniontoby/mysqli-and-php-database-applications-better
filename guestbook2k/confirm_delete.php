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
Application: Guestbook2k
Described in: Chapter 8
Name: confirm_delete.php
Purpose: Confirm, then perform, deletion of entries from the guestbook.

This script will be accessed in two circumstances:

- The 'Delete Entries' button on the edit.php page was pressed.
  This should be the first time that the script is called. The ids
  of the records to be deleted should be passed in via the entry_id[]
  array.

- The 'Confirm Delete' button on this page was pressed. This confirms
  the deletions and will run the delete queries against the database.

The $offset variable is preserved to allow navigation to other entries
in the guestbook after or instead of confirming the deletion.

This script must be run by an authenticated user - i.e., only guestbook
administrators.

*/

include "header.php";
include "authenticate.php";

$page_title = "Confirm Changes";
include "start_page.php";
set_method_variable_value($_POST, ['submit', 'offset', 'entry_id']);

if ($submit == "Delete Entries") {
	// presumably coming from edit.php. print out id values to be
	// deleted and the 'Confirm Delete' submit button

	// because the <form> tag contains no action attribute, it
	// will submit back to this script
	print "<form method=post>\n<ul>\n";
	if (is_array($entry_id)) {
		while (list(,$value) = each($entry_id)) {
			print <<<EOQ
<li>Delete entry #$value?
<input type=hidden name="entry_id[]" value="$value">
EOQ;
		}
	}
	print <<<EOQ
</ul>
<br>
<input type=submit name=submit value="Confirm Delete">
<input type=hidden name=offset value="$offset">
</form>
EOQ;

} elseif ($submit == "Confirm Delete") {
	// presumably coming from the above form on this page. delete entries in the entry_id[] array
	if (is_array($entry_id)) {
		while (list($key,$value) = each($entry_id)) {
			print "<li>Deleting entry #$value\n";
			$q = "delete from guestbook where entry_id = $value";
			safe_query($q);
		}
	}
} else {
	// just in case this script is called directly or in some other unanticipated manner
	print "No action to confirm\n";
}

// display navigational links
nav($offset,"edit.php");

include "end_page.php";

?>
