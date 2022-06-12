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
Name: edit_author.php
Purpose: This script allows a user to update or create a record in
the authors database table.

It is accessed in three circumstances:

- The user has clicked on the 'Create A New Author Entry' displayed
  on the main page of the application (index.php), when editing a
  story (edit_story.php), or at the bottom of this page. In this
  case, the $submit and $author_id variables have no value. The
  script displays a blank form to allow the user to create a new
  author record.

- The user has clicked on a link for a particular author, as displayed
  by the main page. In this case, the $submit variable has no value,
  and $author_id is set to the ID of the record for the editor.
  The information for the author is retrieved and displayed in a form
  for editing.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page. In this case, $submit is set to "Save Changes". The
  script will attempt to write the information from the form to the
  database.

This script will not run unless the user has successfully logged in.

*/

// the header.php script will do authentication
include "header.php";

set_method_variable_value($_GET, ['author_id']);
set_method_variable_value($_POST, ['submit', 'author', 'email', 'bio']);

if ($submit == "Save Changes") {
	if (empty($author_id)) {
		// if we don't have an ID value, no record exists for this author - create one.
		safe_query("insert into authors (author,email,bio) values ('$author','$email','$bio')");

		// get the ID of the new record in the authors table (automatically assigned by MySQL)
		$author_id = mysqli_insert_id($mylink);
	} else {
		// if we have an ID value, a record currently exists for this author - update it.
		if (safe_query("update authors set author='$author', email='$email', bio='$bio' where author_id = $author_id"))
			echo "Success with updating!<br>";
		else
			echo "NOT Success with updating!<br>";
	}
}

if (!empty($author_id)) {
	// if we have an ID value, use the fetch_author() function
	// (defined in functions.php) to get the author's record
	// from the database and set it to global variables.
	fetch_author($author_id);
	$page_title = "Netsloth Content: Edit $author";
} else $page_title = "Netsloth Content: Create Author Entry";

include "start_page.php";

print start_form("edit_author.php");
print hidden_field("author_id",$author_id);

print start_table();

print table_row("<b>Author</b>", text_field("author", $author, 50, 50));
print table_row("<b>Email</b>", text_field("email", $email, 50));
print table_row("<b>Bio</b>", textarea_field("bio", $bio, 50,4));

print end_table();

print paragraph(submit_field("submit","Save Changes"),reset_field());

print end_form();

print paragraph(
	anchor_tag("edit_author.php","Create An Author Entry")
	, "&nbsp;|&nbsp;"
	, anchor_tag("edit_story.php","Create A Story")
	, "&nbsp;|&nbsp;"
	, anchor_tag("index.php","Main Page")
);

include "end_page.php";

?>
