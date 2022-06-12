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
Name: index.php
Purpose: This is the main page of the application.

It is accessed in two ways:

- The user has entered the URL of the application directly, or clicked
  on the 'topic list' link displayed at the top of every page.
  In this case, the $topic_id variable has no value, and a list of
  all the root level topics is displayed as links to this script,
  passing in their topic_id values.

- The user has clicked on a link to a specific topic (e.g. one of the links
  to the root level topics). In this case, the $topic_id variable is set
  to the database ID of that topic, and information about the topic and
  its children is displayed.  Each child topic is listed as a link to
  this script.

*/

include("header.php");
include("start_page.php");

set_method_variable_value($_GET, ['topic_id']);

display_topic($topic_id);

include("end_page.php");
?>
