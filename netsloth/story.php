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
Name: story.php
Purpose: This script displays a story.

It is accessed by links displayed by nav.php, or directly by the user.

*/

include "header.php";
set_method_variable_value($_GET, ['story_id', 'since', 'as_of']);
//$story_id = "11"; $since = "100000"; $as_of = "";

$byline_prefix = "By";
$headline = ""; $subtitle = ""; $body = "";
$bylines = array();
$bios = array();
if (!empty($story_id)) {
	// get the story record from the database
	fetch_story($story_id);

	// get the author(s) assigned to it and build the byline and bio sections
	$result = safe_query("select a.author_id, a.author, a.email, a.bio from story_author_map m, authors a where m.story_id = $story_id and m.author_id = a.author_id");
	while (list($author_id, $author, $email, $bio) = mysqli_fetch_array($result)) {
		$bylines[] = anchor_tag("mailto:$email",$author);
		$bios[] = $bio;
	}
}

$byline = "$byline_prefix ".implode(" and ",$bylines);
$bio = implode("<br>",$bios);

$page_title = "Netsloth: $headline";
include "start_page.php";

// display other stories
include "nav.php";

// and now our fantastically complex layout
print <<<EOQ

<h2>$headline</h2>
<h4>$byline</h4>
<h3>$subtitle</h3>

<p>
$body
</p>
<p>
<hr>
<i>$bio</i>
</p>
EOQ;

include "end_page.php";
?>
