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
Name: admin.php
Purpose: This is the main administrative page of the application.
From here, the user can go on to edit or create content stages
and user records.

It is accessed either directly, by the 'Admin Page' link displayed by the
main application page (index.php) if the user is logged in as an
administrative user, or by the 'Main Admin Page' nav link displayed
at the bottom of the other admin pages.

This script uses the admin authentication script (admin_authenticate.php)
to validate the user. It will not run unless the user has successfully
logged in.

*/

// set the authentication scheme to use for this page
$authentication = "admin";

// the header script will do the authentication
include "header.php";

$page_title = "Administer Content Application";
include "start_page.php";

// print a list of current users
print subtitle("Users");
print start_table();
print table_row("<b>Username</b>", "<b>Real Name</b>", "<b>Email</b>");
$result = safe_query("select user_id,username,name,email from content_users order by username");
while (list($user_id,$username,$name,$email) = mysqli_fetch_array($result)) {
	// display each username as a link to the user record editing page
	print table_row(anchor_tag("admin_user.php?user_id=$user_id",$username), $name, $email);
}
print end_table();

// display a link to allow the administrator to create a new user record
print paragraph(anchor_tag("admin_user.php","Create User"));
print paragraph("<br>");

// display a list of content stages
print subtitle("Stages");
print start_table();
print table_row("<b>Stage</b>", "<b>Description</b>");

$result = safe_query("select stage_id,stage,stage_dsc from content_stages order by stage_id");
while (list($stage_id,$stage,$stage_dsc) = mysqli_fetch_array($result)) {
	// display each stage as a link to the stage editing page (admin_stage.php)
	print table_row(anchor_tag("admin_stage.php?stage_id=$stage_id",$stage), $stage_dsc);
}
print end_table();

// display a link to allow the administrator to create a new content stage
print paragraph(anchor_tag("admin_stage.php","Create Stage"));
// display a link to the main application page
print paragraph(anchor_tag("index.php","Main Page"));


include "end_page.php";

?>
