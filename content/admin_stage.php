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
Name: admin_stage.php
Purpose: This script allows the user to update or create a record
in the content_stages database table. The user can also use this
form to set which users have access to a particular stage.

It is accessed in two circumstances:

- The user has clicked on the 'Create Stage' link displayed by
  the main admin page (admin.php) or at the bottom of the other
  admin pages.  In this case, the $submit and $stage_id variables
  have no value, and a blank form is displayed.

- The user has clicked on a link for a specific stage displayed by
  the main admin page. In this case, the $submit variable has no
  value, and the $stage_id variable is set to the ID of a record
  in the content_stages table. The script retrieves that record and
  displays it in a form for editing.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page.  In this case, $submit is set to "Save Changes",
  and the script attempts to write the information from the form
  to the content_stages table. It then sets up access to the stage
  to the specified users, creating a new '<stage name>_stories' table
  if one does not exist (e.g., "writing_stories" for the 'Writing'
  stage). MySQL read/write privilege is granted on this table to
  the users, and their ability to access it is stored in the
  user_stage_map table.

  We have to create a separate table for each stage in order to use
  MySQL grants to control access. MySQL does not allow (as of 3.23)
  grants to be set based on the content of a table, so we can't do
  something like "grant select on stories where stage in ('Writing','Live')".

This script will not run unless the user has successfully logged in.

*/

// set the authentication scheme to use
$authentication = "admin";

// the header.php script will do the authentication
include "header.php";

$page_title = "Administer Content : Stages";
include "start_page.php";

set_method_variable_value($_GET, ['stage_id']);
set_method_variable_value($_POST, ['submit', 'stage', 'stage_dsc', 'stage_id']);

if ($submit == "Save Changes") {
	// the user has submitted the form - update the database

	// remove any HTML tags from the stage name and description
	$stage = cleanup_text($stage);
	$stage_dsc = cleanup_text($stage_dsc);

	if (empty($stage_id)) {
		// if we don't have an ID for the stage, this must be a new record. create it.
		safe_query("insert into content_stages (stage,stage_dsc) values ('$stage','$stage_dsc')");

		// get the ID of the newly created record (automatically assigned by MySQL)
		$stage_id = mysqli_insert_id($mylink);
	} else
		safe_query("update content_stages set stage = '$stage', stage_dsc = '$stage_dsc' where stage_id = $stage_id"); // we have an ID for this stage, so a record currently exists in the content_stages table. update it.

	// set the name of the stage table used for grants.
	$stage_table = strtolower($stage) . "_stories";

	// check to see if the stage table exists. if not, create it.
	$result = safe_query("show tables like '$stage_table'");
	$rows = mysqli_num_rows($result);
	if ($rows == 0)
		safe_query("create table $stage_table (story_id integer not null, unique (story_id))");

	// remove existing privileges on the stage table (if any)
	// (we can't use 'revoke all privileges' because it returns
	// an error if no privileges currently exist for the table.)
	safe_query("delete from mysql.tables_priv where Db = 'netsloth' and Table_name = '$stage_table'");
	safe_query("flush privileges");

	// remove existing user access records for this stage
	safe_query("delete from user_stage_map where stage_id = $stage_id");

	// the variable $users will be passed in as an array if any
	// of the checkbox fields for users were checked in the form.
	if (is_array($users)) {
		while (list(,$username) = each($users)) {
			// grant access on this stage to the user
			safe_query("grant select,insert,delete,update on $stage_table to $username");

			// record the ability of the user to access this stage
			safe_query("insert into user_stage_map (stage_id,user_id) select $stage_id, user_id from content_users where username='$username'");
		}
	}
}

if (!empty($stage_id)) {
	// if the ID of a specific stage was passed in, use fetch_content_stage() (defined in functions.php)
	// to get its record from the database and set it into global variables.
	fetch_content_stage($stage_id);
}

print start_form("admin_stage.php");
print hidden_field("stage_id",$stage_id);
print subtitle("Stage Info");
print start_table();
print table_row("<b>Stage:</b>", text_field("stage",$stage,20));
print table_row("<b>Description:</b>", textarea_field("stage_dsc", $stage_dsc, 50, 4));
print end_table();

print subtitle("User Access");
print start_table();
print table_row("<b>User</b>", "<b>Name</b>");
if (empty($stage_id))
	$query = "select '' as checked, username, name from content_users"; // if we are creating a new stage, just get a list of all users
else
	$query = "select distinct if(m.user_id is null,'-',u.username) as matchvalue, u.username, u.name from content_users u, content_stages s, user_stage_map m where u.user_id = m.user_id and m.stage_id = s.stage_id and s.stage_id = $stage_id";
//	$query = "select distinct if(m.user_id is null,'-',u.username) as matchvalue, u.username, u.name from content_users u, content_stages s left join user_stage_map m on u.user_id = m.user_id and m.stage_id = s.stage_id where s.stage_id = $stage_id";
	// if we are updating an existing stage, get a list of all users, along with information about their current access to the stage

$result = safe_query($query);
while (list($matchvalue,$username,$name) = mysqli_fetch_array($result)) {
	// if the user has access to this stage, $matchvalue will be set to the username. if not, it will be set to "-".
	// the checkbox_field() function (defined in /book/functions/forms.php) will use this to set the field on or not.
	print table_row(checkbox_field("users[]", $username, "", $matchvalue), $username, $name);
}
print end_table();
print paragraph(submit_field("submit", "Save Changes"), reset_field());
print end_form();
print paragraph(
	anchor_tag("admin_stage.php", "Create Stage")
	, "&nbsp;|&nbsp;"
	, anchor_tag("admin_user.php", "Create User")
	, "&nbsp;|&nbsp;"
	, anchor_tag("admin.php", "Main Admin Page")
);

include "end_page.php";

?>
