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
Name: index.php
Purpose: This is the main page of the application. It displays links
allowing the user to edit or create story and author records,
and preview the content site as of any date. It requires the user
to log in with a valid MySQL username and password.

The script displays a list of stories currently in production
(i.e. in any stage prior to Live), and if the user has access,
Live stories with a publish date equal to or greater than the date
in the $live_limit variable.

It is accessed in three circumstances:

- The user has gone directly to the URL, or clicked on the 'Main Page'
  link displayed by any of the other pages of the application. In this
  case, the $live_limit variable has no value, and if the user has
  access to Live stories, $live_limit defaults to the current date.

- The user has pressed the 'Go' button next to the 'live_limit' field
  (labeled "Get Live stories published on or after:") in a form displayed
  by this page. In this case, $live_limit is set to the submitted value.

- The user has pressed the 'Log In As New User' button in the form
  displayed at the bottom of this page.  In this case, the authentication
  script run by this script (authenticate.php) will force the user
  to redo authentication, allowing them to enter a different username
  and password if they like.

*/

// the header.php script will do authentication
include "header.php";
include "start_page.php";

// get a list of stories currently in workflow (i.e. not Killed and not Live) and use the list_stories() function (defined in functions.php) to display them.
$result = safe_query("select s.story_id, s.headline, s.publish_dt, c.stage_id, c.stage from stories s, content_stages c, content_users u, user_stage_map m where u.username = '$this_username' and u.user_id = m.user_id and m.stage_id = c.stage_id and c.stage_id = s.stage_id and c.stage != 'Live' order by stage_id, headline");
// the $in_table flag is set to 1 if list_stories() displayed at least one story, and thus opened an HTML table.
$in_table = list_stories($result);

// check to see if the user has access to Live stories.
$result = safe_query("select m.stage_id from user_stage_map m, content_stages c, content_users u where u.username = '$this_username' and u.user_id = m.user_id and m.stage_id = c.stage_id and c.stage = 'Live'");
$can_see_live = mysqli_num_rows($result);

if ($can_see_live != 0) {
	// the user does have access to Live stories. display any stories that are Live and that will
	// be published on or after the date in the $live_limit variable.

	if (empty($live_limit)) {
		// if no date has been specified, use the current date
		$result = safe_query("select current_date");
		$live_limit = mysqli_result($result,0);
	}

	// get the stories and use list_stories() to display them.
	$result = safe_query("select s.story_id, s.headline, s.publish_dt, c.stage_id, c.stage from stories s, content_stages c where c.stage = 'Live' and c.stage_id = s.stage_id and s.publish_dt >= '$live_limit' order by stage_id, publish_dt, headline");
	$in_table = list_stories($result,$in_table);
}

if ($in_table != 0)
	print end_table(); // at least one story has been printed, so the story table has been opened - close it.

if ($can_see_live != 0) {
	// if the user has access to Live stories, display a form allowing them to see Live stories published on or after any arbitrary date.
	print paragraph(
		start_form("index.php")
		, "Get Live stories published on or after "
		, text_field("live_limit",$live_limit)
		, submit_field("go","Go")
		, end_form()
	);
}

if (empty($as_of)) {
	// if no value is passed in for the $as_of variable, use the current date. (this should always be the case.)
	$result = safe_query("select current_date");
	$as_of = mysqli_result($result,0);
}

// display a form allowing the user to preview the content site
// as of any arbitrary date.
print paragraph(
	start_form("../netsloth/index.php", array("method"=>"get","target"=>"preview"))
	, "Preview Live Site as of "
	, text_field("as_of",$as_of)
	, submit_field("go","Go")
	, end_form()
);

print paragraph(anchor_tag("edit_story.php","Create A New Story"));

// list authors
print subtitle("Edit Author Data");

print start_table();
print table_row("<b>Author</b>", "<b>Email</b>");
$result = safe_query("select author_id, author, email from authors");
while (list($author_id,$author,$email) = mysqli_fetch_array($result))
	print table_row(anchor_tag("edit_author.php?author_id=$author_id",$author), anchor_tag("mailto:$email",$email));
	// display each author as a link to the author editing page (edit_author.php).

print end_table();
print paragraph(anchor_tag("edit_author.php","Create A New Author Entry"));


// display a form allowing the user to log in again with a new MySQL username and password (see authenticate.php for notes explaining how this works).
print paragraph(start_form("index.php"), hidden_field("olduser",$PHP_AUTH_USER), submit_field("newuser","Log In As New User"), end_form());


$result = safe_query("select username from content_admin where username = '$this_username'");
if (mysqli_num_rows($result) != 0)
	print paragraph(anchor_tag("admin.php","Admin Page"));	// if the current user is also an administrator, display a link to the main admin page.

include "end_page.php";

?>
