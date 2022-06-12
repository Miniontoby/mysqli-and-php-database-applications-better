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
Purpose: This is the main page of the content site managed by
this application. It calls nav.php to displays a list of stories.

It is accessed in three circumstances:

- The user has come to the site directly. In this case, the $as_of
  and $since variables have no value, and the default story list
  is displayed (see nav.php).

- The user has pressed the 'Go' button in the 'Preview Live Site'
  form displayed by the main page of the application
  (/book/content/index.php). In this case, the $as_of variable
  is set to the date submitted by the form, and the $since variable
  has no value. The script displays the list of stories that
  would have been, or will be, the default on the date in $as_of.

- The user has clicked on one of the 'Since' links displayed by
  this page.  In this case, the $since variable is set to a number
  representing a span of days. This value is used by nav.php to
  extend the list of stories displayed farther back in time than
  is the default.  (If the user has previously come to this page
  with $as_of set to a value, this value is retained in the
  'Since' links, and used as described above.)

*/

include ("header.php");

$page_title = "Netsloth: Latest Stories";
include ("start_page.php");

print "<h2>$page_title</h2>\n";
set_method_variable_value($_GET, ['as_of', 'since']);
$since_extra = empty($as_of) ? "" : "&as_of=$as_of";

include ("nav.php");

print "<br>";
print "<b class='story_menu'>See Stories From Last: &nbsp; ". anchor_tag("index.php?since=14$since_extra","14 Days") . " &nbsp; " . anchor_tag("index.php?since=30$since_extra","30 Days") . " &nbsp; " . anchor_tag("index.php?since=365$since_extra","Year") . " &nbsp; " . anchor_tag("index.php?since=100000$since_extra","All Stories") . " &nbsp;</b>";
include ("end_page.php");
?>
