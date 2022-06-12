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
Application: Threaded Discussion
Described in: Chapter 12
Name: write_topic.php
Purpose: This script allows a user to create a topic or reply to an existing
one.

It is accessed in N circumstances:

- The user has clicked on the 'new topic' link displayed at the top of every
  page.  In this case, the $submit and $topic_id variables will have no value,
  and a blank form will be displayed. The user can submit this form to create
  a new root-level topic.

- The user has clicked on the 'Reply to this' link displayed under the
  the description of a topic. In this case, the $submit variable will have
  no value, and the $topic_id variable will be set to the ID of the topic
  being replied to. This ID will be used as the parent_id of
  the new topic. Information about the parent topic is displayed, followed
  by an HTML form with the name field set to "Re: " plus the name of the
  parent topic. The user can submit this form to create a new topic.

- The user has pressed the 'Create' button in the form displayed by
  this page. In this case, the $submit variable is set to "Create",
  and the $parent_id variable is set to either 0 (for a new root-level
  topic) or the ID of the topic being replied to. The script
  will create a new record in the topics table and set the $topic_id
  variable to its ID. An HTTP 'Location' header is transmitted, and
  the user is redirected to index.php to display the new topic.

*/

include("header.php");
set_method_variable_value($_GET, ['topic_id']);
set_method_variable_value($_POST, ['submit', 'name', 'author', 'description', 'parent_id', 'root_id', 'topic_id']);

if ($submit == "Create"){
	$topic_id = create_topic($name, $author, $description, $parent_id, $root_id);
	if ($topic_id){
		header("Location: index.php?topic_id=$topic_id");
	}
	exit;
}

$page_title = "Write Topic";
include("start_page.php");

if (!empty($topic_id)) {
	// use the display_topic() function (defined in functions.php) to display information about the topic being replied to.
	// it returns the root_id, parent_id, and name values for that topic.
	list($root_id, $parent_id, $name) = display_topic($topic_id,0);

	print paragraph("<hr><b>Care to comment?</b>");

	// set the name of the new topic to "Re: [parent's name]"
	$name = "Re: $name";
} else {
	// topic_id is empty - set up to create a new root-level topic
	$topic_id = 0;
	$root_id = 0;
	$name = "";
}

print start_form("write_topic.php");

// the parent_id of the new topic will be the topic_id of the topic
// being replied to (0 if this is a new root topic)
print hidden_field("parent_id",$topic_id);

// the root_id of the new topic will be the same as that of the
// parent topic (0 if this is itself a new root topic)
print hidden_field("root_id",$root_id);

print start_table();
print table_row("<b>Subject:</b>", text_field("name", $name, 50));
print table_row("<b>Your Name:</b>", text_field("author","",50));
print table_row("<b>Your Words Here:</b>", textarea_field("description","",60,10));
print end_table();

print paragraph(submit_field("submit","Create"));

print end_form();

include("end_page.php");

?>
