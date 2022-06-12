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
Name: nav.php
Purpose: This script displays a list of stories published within
a range of time, as defined by the $as_of and $since variables.
The default is to retrieve all stories published from today
through 7 days ago.

It is accessed in two circumstances:

- By an include statement in index.php. In this case, the $story_id
  variable has no value, and the list is formatted to occupy the
  main part of the page as an index into the site.

- By an include statement in story.php. In this case, $story_id is
  set to the ID value of the story to be displayed, and the list is
  formatted to occupy the right-hand column of the page.

*/

set_method_variable_value($_GET, ['story_id', 'since', 'as_of']);

// set default values for $as_of and $since
if (empty($since)) $since = 7;
$qas_of = empty($as_of) ? "curdate()" : "'$as_of'";
if ($as_of == "") {
	$as_of = date("Ymd");
}

// get Live stories with publish_dt values in the interval from
// ($as_of minus $since days) through $as_of
$query = "select s.story_id, s.publish_dt, s.headline, s.summary, s.byline_prefix, a.author_id, a.author, a.email from content_stages c, stories s, story_author_map m, authors a where s.publish_dt >= date_sub($qas_of, interval $since day) and s.publish_dt <= $qas_of and s.stage_id = c.stage_id and c.stage = 'Live' and m.story_id = s.story_id and m.author_id = a.author_id order by publish_dt desc, story_id desc";
$result = safe_query($query);

// set up default attributes for the table
$tableatts = array("cellpadding"=>10, "cellspacing=>10");
if (!empty($story_id)) {
	// we're displaying a story, so be skinny and green
	$tableatts["cellspacing"] = 0;
	$tableatts["align"] = "right";
	$tableatts["bgcolor"] = "lightgreen";
	$tableatts["width"] = 100;
}
print start_table($tableatts);

// set default font face for story list
$font_face = "sans-serif";

while ($n = mysqli_fetch_object($result)) {
	$story_cell = font_tag(3,$font_face);
	if ($n->story_id == $story_id) $story_cell .= "<b>{$n->headline}</b>";
	else $story_cell .= anchor_tag("story.php?story_id={$n->story_id}&since={$since}&as_of={$as_of}", $n->headline);
	$story_cell .= "</font><br>". font_tag(1,$font_face) . "{$n->publish_dt}</font>";
	if (!empty($n->summary) && empty($story_id))
		// only display a summary if a) there is one and b) we're not displaying a story
		$story_cell .= "<br>" . font_tag(2,$font_face) . "{$n->summary}.</font>";

	if (!empty($n->author))
		$story_cell .= "<br>" . font_tag(1,$font_face) . "<i>{$n->byline_prefix} {$n->author}</i></font>";

	$story_cell .= "<br><br>";
	print table_row($story_cell);
}
print end_table();
?>
