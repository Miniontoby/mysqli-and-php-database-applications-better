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
Name: admin_user.php
Purpose: This script allows an administrator to update or create a record in
the users database table. It also allows the administrator to update the
stages to which the user being edited has access.

It is accessed in three circumstances:

- The user has clicked on the 'Create User' link displayed by the main
  admin page (admin.php) or at the bottom of all the other admin pages.
  In this case, the $submit and $user_id variables have no value, and
  the script will display a blank form to allow for the creation of
  a new user record.

- The user has clicked on a link for a specific user, as displayed by
  the main admin page. In this case, $submit has no value, and $user_id
  is set to the ID of the record for the user in the users table. The
  script will retrieve that record and display it in a form for editing,
  along with information about the content stages to which the user
  currently has access.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page.  In this case, $submit is set to "Save Changes". The
  script will attempt to write the information from the form to the
  users table. It then sets up access for the user to the specified
  content stages.

This script will not run unless the user has successfully logged in.

*/

// set the authentication scheme to use
$authentication = "admin";

// the header.php script will do the authentication
include "header.php";

$page_title = "Administer Content : Users";
include "start_page.php";

ini_set('display_errors', 2);
set_method_variable_value($_GET, ['user_id']);
set_method_variable_value($_POST, ['submit', 'user_id', 'username', 'name', 'email']);
$host = 'localhost';

if ($submit == "Save Changes") {
	if (empty($user_id)) {
		// if we don't have an ID value, there is no record for this user - create one
		safe_query("insert into content_users (username, name, email) values ('$username', '$name', '$email')");

		// get the ID of the new record in the users table (automatically assigned by MySQL)
		$user_id = mysqli_insert_id($mylink);
	} else {
		// if we have an ID value, a record for this user currently exists in the users table - update it
		if (safe_query("update content_users set username='$username', name='$name', email='$email' where user_id = $user_id"))
			echo "Updated successfully!<br>";
		else
			echo "Update did NOT successeed!<br>";
	}

	// check to see if this user has been granted access to the netsloth database by querying the MySQL user table in the mysql database
	$result = safe_query("select 1 from mysql.user where User = '$username'");
	$rows = mysqli_num_rows($result);
	if ($rows == 0){
		// if this user is not found, grant them access to netsloth
		if (safe_query("grant usage on netsloth.* to '$username'@'$host' IDENTIFIED BY '$password'"))
			echo "Granted with success!<br>";
		else
			echo "No success with granting!<br>";
	}

	if (!empty($password))
		safe_query("set password for '$username'@'$host' = password('$password')"); // if the password field is not blank, create a MySQL password for this user

	// remove any existing table-specific privileges for this user in the netsloth database
	safe_query("delete from mysql.tables_priv where Db = 'netsloth' and User = '$username'");
	safe_query("flush privileges");

	// set up standard read/write privileges for this user on the main tables of the netsloth database
	safe_query("grant select,insert,update,delete on netsloth.stories to '$username'@'$host'");
	safe_query("grant select,insert,update,delete on netsloth.story_versions to '$username'@'$host'");
	safe_query("grant select,insert,update,delete on netsloth.authors to '$username'@'$host'");
	safe_query("grant select,insert,update,delete on netsloth.story_author_map to '$username'@'$host'");

	// set up read-only privileges for this user on the tables used to determine what content stages a user can access
	safe_query("grant select on netsloth.content_admin to '$username'@'$host'");
	safe_query("grant select on netsloth.content_users to '$username'@'$host'");
	safe_query("grant select on netsloth.content_stages to '$username'@'$host'");
	safe_query("grant select on netsloth.user_stage_map to '$username'@'$host'");

	// remove any existing stage access records for this user
	safe_query("delete from user_stage_map where user_id = $user_id");

	// the variable $stages will be passed in as an array if any of the checkbox fields for content stages were checked in the form.
	if (is_array($stages)) {
		while (list(,$stage) = each($stages)) {
			// set the name of the access table for this stage (see admin_stage.php for notes about why these tables exist.)
			$stage_table = strtolower(trim($stage)) . "_stories";

			// grant access on this stage to this user
			safe_query("grant select,insert,update,delete on $stage_table to '$username'@'$host'");

			// record this user's access to this stage
			$pquery = safe_query("insert into user_stage_map (user_id, stage_id) select $user_id, stage_id from content_stages where stage = '$stage'");
		}
	}
}

if (!empty($user_id)) {
	// if we have a specific ID value, use the fetch_content_user() function (defined in functions.php) to get that record
	// from the users table and set it to global variables.
	fetch_content_user($user_id);
}

print start_form("admin_user.php");
print hidden_field("user_id", $user_id);
print subtitle("User Info");
print start_table();
print table_row("<b>Username:</b>", text_field("username", $username, 20, 20));
print table_row("<b>Password:</b>", password_field("password", "", 10, 10));
print table_row("<b>Real Name:</b>", text_field("name", $name, 50, 50));
print table_row("<b>Email:</b>", text_field("email", $email, 50));
print end_table();

print subtitle("Stage Access");
print start_table();
print table_row("","<b>Stage</b>","<b>Description</b>");
if (empty($user_id))
	$query = "select '' as matchvalue, stage_id, stage, stage_dsc from content_stages"; // if this is a new user, just get a list of all content stages
else {
	// if this is an existing user, get a list of all content stages, along with information about that user's current access to each stage
	$query = "select distinct if(m.user_id is null,'-',s.stage) as matchvalue, s.stage_id, s.stage, s.stage_dsc from content_stages s, content_users u, user_stage_map m where s.stage_id = m.stage_id and m.user_id = u.user_id and u.user_id=$user_id";
//	$query = "select distinct if(m.user_id is null,'-',s.stage) as matchvalue, s.stage_id, s.stage, s.stage_dsc from content_stages s, content_users u left join user_stage_map m on s.stage_id = m.stage_id and m.user_id = u.user_id where u.user_id=$user_id";
}

$result = safe_query($query);
while (list($matchvalue,$stage_id,$stage,$stage_dsc) = mysqli_fetch_array($result)) {
	// if this user has access to this stage, $matchvalue will be set to the name of the stage. if not, it will be set to "-".
	// the checkbox_field() function (defined in /book/functions/forms.php) will use this to set the checkbox field on or not.
	print table_row(checkbox_field("stages[]","$stage","",$matchvalue), $stage, $stage_dsc);
}
print end_table();
print paragraph(submit_field("submit","Save Changes"), reset_field());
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
