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
Application: Content Management
Described in: Chapter 11
Name: functions.php
Purpose: This script defines functions used in this application.

It is accessed by an include statement in header.php.

*/


// int fetch_story ([int story_id])

// This function uses the fetch_record() function (defined in
// /book/functions/db.php) to get the record identified by the argument
// from the stories database table and set its values as global variables.

function fetch_story ($story_id="") {
	return fetch_record("stories","story_id",$story_id);
}

// int fetch_story_version([int story_id [, string modify_timestamp]])

// This function uses fetch_record() to get the record identified
// by the arguments from the story_versions database table and
// set its values as global variables.

function fetch_story_version ($story_id="",$modify_dt="") {
	return fetch_record("story_versions", array("story_id","modify_dt"), array($story_id,"'$modify_dt'"));
}


// int fetch_author([int author_id])

// This function uses fetch_record() to get the record identified
// by the argument from the authors database table and
// set its values as global variables.

function fetch_author ($author_id="") {
	return fetch_record("authors","author_id",$author_id);
}


// int fetch_content_user([int user_id])

// This function uses fetch_record() to get the record identified
// by the argument from the content_users database table and
// set its values as global variables.

function fetch_content_user ($user_id="") {
	return fetch_record("content_users","user_id",$user_id);
}


// int fetch_content_stage([int stage_id])

// This function uses fetch_record() to get the record identified
// by the argument from the content_stages database table and
// set its values as global variables.

function fetch_content_stage ($stage_id="") {
	return fetch_record("content_stages","stage_id",$stage_id);
}


// int list_stories (int result [, int in_table])

// This function prints out the list of stories pointed to by
// the MySQL result set identifier in the first argument.
// If the second argument is not empty, no table header will
// be printed out; otherwise, the table header will be displayed
// before displaying the first row of the result set, and the
// $in_table flag will be set to 1. The function returns the value
// of $in_table (0 if there were no rows in the result set,
// otherwise 1).

function list_stories($result, $in_table="") {
	// if no value is passed in for $in_table, initialize it to 0.
	if (empty($in_table)) $in_table = 0;

	while ($row = mysqli_fetch_array($result)) {
		if ($in_table == 0) {
			// we don't seem to be in a table - start one.
			print subtitle("Edit Stories");
			print start_table();
			print table_row("<b>Stage</b>", "<b>Story</b>", "<b>Publish Date</b>");

			// set the $in_table flag to avoid printing out the table header again.
			$in_table = 1;
		}

		// display each story as a link to the story editing page (edit_story.php).
		print table_row($row["stage"], anchor_tag("edit_story.php?story_id=".$row["story_id"], $row["headline"]), $row["publish_dt"]);
	}
	return $in_table;
}
?>
