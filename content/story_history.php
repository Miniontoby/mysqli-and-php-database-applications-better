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
Name: story_history.php
Purpose: This script displays a list of versions for a story.

It is accessed via the 'Story History' link displayed by the
story editing page (edit_story.php). The $story_id variable
is set to the database ID of a particular story. The script
retrieves information about each record in the story_versions
database table for that story ID, displaying them as links
to the story editing page for the particular story ID and
modify date that identifies a version record.

If no story ID is supplied, an error is printed out and the script
exits.

This script will not run unless the user has successfully logged in.

*/

// the header.php script will do authentication
include "header.php";

set_method_variable_value($_GET, ['story_id']);
if (empty($story_id)) {
	print paragraph(
		subtitle("No story to show history for")
		, anchor_tag("index.php","Main Page")
	);
	exit;
}

$page_title = "Netsloth: Story History for Story $story_id";
include "start_page.php";

print start_table();

print table_row("<b>Modify Date</b>", "<b>Modified By</b>", "<b>Stage</b>");

// get a list of existing versions of the story, in reverse
// chronological order. there should always be at least one
// version, matching the current record in the stories table.
// use the MySQL date_format() function to construct a more-readable
// version of the modify_dt timestamp value.
$query = "select v.modify_dt, v.modify_by, v.stage_id, c.stage, date_format(modify_dt, '%Y-%m-%d %T') as modify_dt_string from story_versions v left join content_stages c on v.stage_id = c.stage_id where v.story_id = $story_id order by modify_dt desc";
$result = safe_query($query);

while (list($modify_dt,$modify_by,$stage_id,$stage,$modify_dt_string) = mysqli_fetch_array($result)) {
	if (empty($stage))
		$stage = "No stage $stage_id"; // if somehow a story is assigned to an invalid stage, use a default stage name value.

	// display the story version as a link to the story editing page,
	// passing in the story ID and the modify_dt timestamp for the
	// version. this allows a user to review and revert to an
	// previous version of a story.
	print table_row(
		anchor_tag("edit_story.php?story_id=$story_id"
				."&modify_dt=$modify_dt"
			, $modify_dt_string
		)
		, $modify_by
		, $stage
	);
}

print end_table();

// print out navigational links for the story
print paragraph(
	anchor_tag("../netsloth/story.php?story_id=$story_id"
		,"Preview Story"
		,array("target"=>"preview")
	)
	, "&nbsp;|&nbsp;"
	, anchor_tag("edit_story.php?story_id=$story_id", "Edit Story")
	, "&nbsp;|&nbsp;"
	, anchor_tag("index.php", "Main Page")
);

include "end_page.php";

?>
