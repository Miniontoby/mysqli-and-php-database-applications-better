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
Name: edit_story.php
Purpose: This script allows the user to update or create a record
in the stories database table. The user can also assign an author
to the story, set its stage in the content workflow (Writing, Proofreading,
Live, etc.), and upload a file from the user's computer to use
as the body of the story.

It is accessed in five circumstances:

- The user has clicked on the 'Create A Story' link displayed by
  the main page of the application (index.php) or the author
  editing page (edit_author.php). In this case, the $submit and
  $story_id variables have no value. The script will display
  a blank form for creating a new story record.

- The user has clicked on the link for a specific story, as displayed
  on the main page. In this case, the $submit variable has no value,
  and $story_id is set to the database ID for the story's record
  in the stories table.  The script retrieves that record and displays
  it in a form for editing, along with information about the story's
  author and current stage.

- The user has clicked on the link for a specific version of a story,
  as displayed by the story history page (story_history.php). In this
  case, $submit has no value, $story_id is set to the database ID
  of the story, and the $modify_dt variable is set to the timestamp
  of the version to be edited.  The record for this version is
  retrieved from the story_versions table and displayed in the form
  for review. If the user saves this information, it will update
  the main story table, creating a new version. This allows users
  to revert a story to earlier versions.

- The user has pressed the 'Save Changes' button in the form displayed
  by this page. In this case, $submit is set to "Save Changes", and
  $story_id is the database ID of the story being edited, or blank if
  this is a new story. The script attempts to update or create the record
  for the story in the stories database table, and inserts a copy of the
  updated record into the stories_versions.  It also updates information
  about the author of the story in the story_author_map table.
  If the content stage of the story has changed, the script removes
  the record for the story from the '<stage>_stories' table
  (e.g. writing_stories) for its old stage (if any), and then adds
  a record to the stage table for its new stage.

- The user has pressed the 'Upload Body File' button in the form
  displayed by this page. In this case, $submit is set to "Upload Body File".
  The script checks the $bodyfile variable, which is set by a file-upload
  field in the form. If $bodyfile is not empty and not equal to "none"
  (the value PHP sets it to if no file on the user's computer has been
  selected), the script will read the uploaded copy of the file and
  display it in the body textarea field of the form.  All other information
  from the form is retained and re-displayed.

This script will not run unless the user has successfully logged in.

*/

// header.php will do authentication
include "header.php";

set_method_variable_value($_GET, ['story_id']);
set_method_variable_value($_POST, ['submit', 'story_id', 'headline', 'stage_id', 'publish_yr', 'publish_mn', 'publish_dy']);

if ($submit == "Save Changes") {
	if (empty($story_id)) {
		// if we have no ID value, this is a new story. create a record for it in the stories table.
		if (safe_query("insert into stories (headline) values ('$headline')"))
			echo "Created story with success!<br>";
		else
			echo "Creating story did NOt successeed!<br>";

		// get the ID value of the new record in stories (automatically assigned by MySQL)
		$story_id = mysqli_insert_id($mylink);
	} else {
		// if we have an ID value, this is an existing story. get the name of its current stage.
		$result = safe_query("select s.stage from content_stages s, stories t where t.story_id = $story_id and t.stage_id = s.stage_id");
		$oldstage = mysqli_result($result,0);

		// set the name of the stage access table for the old stage
		// (see admin_stage.php for notes about the purpose and use of the stage access tables.)
		$oldstage_table = strtolower(trim($oldstage))."_stories";

		// remove the story from the old stage access table
		safe_query("delete from $oldstage_table where story_id = $story_id");
	}
	if (empty($stage_id)) {
		// if no stage was selected in the form, use the 'Writing' stage by default.
		$result = safe_query("select stage_id from content_stages where stage = 'Writing'");
		$stage_id = mysqli_result($result,0);
		$stage = "Writing";
	} else {
		// get the name of the selected stage
		$result = safe_query("select stage from content_stages where stage_id = $stage_id");
		$stage = mysqli_result($result,0);
	}
	// set the name of the stage access table for the new stage
	$stage_table = strtolower(trim($stage))."_stories";

	// create or update a record for this story in the stage access
	// table for the new stage.
	safe_query("replace into $stage_table (story_id) values ($story_id)");


	if (!empty($publish_yr) && !empty($publish_mn) && !empty($publish_dy))
		$publish_dt = "'$publish_yr-$publish_mn-$publish_dy'"; // build a publish date from the three related select fields in the form, if all three were set to a value.
	elseif ($stage == "Live")
		$publish_dt = "now()"; // if no publish date was set and the story is being set to the 'Live' stage, use a default publish date of now (i.e., the story will go live immediately).
	else
		$publish_dt = "null"; // if no publish_dt was set and the story is not Live, set $publish_dt to "null" for use in the query.

	// update the story record in the database
	$query = "update stories set stage_id = $stage_id, publish_dt = $publish_dt, headline = '$headline', subtitle = '$subtitle', byline_prefix = '$byline_prefix', summary = '$summary', body = '$body' where story_id = $story_id";
	if (safe_query($query))
		echo "Updated the story details!<br>";
	else
		echo "Did NOT update the story details!<br>";


	// now save a copy of the updated record in the story_versions
	// table. this keeps the history of the story complete up to
	// the present moment.
	$query = "insert into story_versions (modify_by, story_id, stage_id, publish_dt, headline, subtitle, byline_prefix, summary, body) select '$this_username' as modify_by, story_id, stage_id, publish_dt, headline, subtitle, byline_prefix, summary, body from stories where story_id = $story_id";
	safe_query($query);

	if (!empty($author_id)) {
		// if an author was selected for the story, remove any
		// current link between the story and an author, and
		// add a link for the selected author.
		safe_query("delete from story_author_map where story_id = $story_id");
		safe_query("insert into story_author_map (story_id, author_id) values ($story_id, $author_id)");
	}
}

if (empty($story_id)) {
	// if we have no ID value, this is a new story
	$page_title = "Netsloth: Create Story";

	// use the default value of $byline_prefix (this is added to the name of the author to construct
	// the full byline displayed with the story. storing it in a field allows the use to set it to other values - e.g. "Edited by");
	$byline_prefix = "By";
} else {
	// if we have an ID value, this is an existing story - get information about it from the database

	if (empty($modify_dt))
		fetch_story($story_id); // if no timestamp value is passed in, get the current version of the story from the stories table.
	else
		fetch_story_version($story_id,$modify_dt); // if a timestamp is passed in, get the version of the story it identifies from the story_versions table.

	// get the name of the current stage of the table.
	$result = safe_query("select stage from content_stages where stage_id = $stage_id");
	$stage = mysqli_result($result,0);
	if (!empty($stage)) {
		// if the story is assigned to a stage, set the name of the stage access table and attempt to select
		// the story's ID value from it
		$stage_table = strtolower(trim($stage))."_stories";
		$result = mysqli_query($mylink, "select a.story_id from $stage_table a, content_users u, user_stage_map m where a.story_id = $story_id and u.username = '$this_username' and u.user_id = m.user_id and m.stage_id = $stage_id");
		if ($result === false || mysqli_num_rows($result) == 0) {
			// if the query has failed, the user has not been granted MySQL select access to the stage
			// access table, and thus does not have permission to edit this story. print out an error and exit.
			print subtitle("You do not have the ability to edit stories in the $stage stage.");
			print paragraph(anchor_tag("index.php","Main Page"));
			exit;
		}
	}

	// get the ID value for the author currently linked to this story (if any).
	$result = safe_query("select author_id from story_author_map where story_id = $story_id");
	if ($result && mysqli_num_rows($result) > 0) $author_id = mysqli_result($result,0);

	$pubarr = explode("-", $publish_dt);
	if (count($pubarr) == 3) {
		$publish_yr = intval($pubarr[0]);
		$publish_mn = intval($pubarr[1]);
		$publish_dy = intval($pubarr[2]);
	}

	// set the page title to reflect the action the user may perform.
	$page_title = "Netsloth: Edit Story. Stage: $stage";
}

if ($submit == "Upload Body File" && !empty($bodyfile) && $bodyfile != "none") {
	// the user has uploaded a text file from their computer - display it in the body texarea field.

	$body = implode("\n", file($bodyfile));

	// strip out extraneous tags added by the Netscape HTML editor (this is included as an example of the kind special-case cleanup
	// you will need to do for whatever editor is typically used to create HTML files.)
	$body = mb_eregi_replace("^.*<body[^>]*>","",$body);
	$body = mb_eregi_replace("</body.*$","",$body);
}

$body = stripslashes($body);
$headline = stripslashes($headline);
$subtitle = stripslashes($subtitle);
$summary = stripslashes($summary);

$newbody = "";
if (!empty($body)) {
	if (!mb_eregi("<p", $body)) {
		// if the user has just typed in plain text separated by blank lines, wrap the paragraphs in <p> tags.
		// initialize the new body
		// split the current body on newlines
		$lines = explode("\n", $body);

		// initialize the flag indicating that we're actually in a paragraph (as opposed to a series of blank lines)
		$in_p = 0;

		// walk through the array of lines
		while (list(,$line) = each($lines)) {
			if (mb_ereg("[^[:space:]]",$line)) {
				// if there is a non-whitespace character in this line, we're in a paragraph.

				if (!$in_p) $newbody .= "<p>\n"; // if we aren't in a paragraph yet, start one.

				// add the line to the new body.
				$newbody .= "$line\n";
				$in_p = 1;
			} elseif ($in_p) {
				// only close a paragraph if we're really in one.
				$newbody .= "</p>\n\n";
				$in_p = 0;
			}
			// if we haven't seen a non-whitespace line yet, just discard this line.
		}
		if ($in_p) $newbody .= "</p>\n"; // if we ended inside a paragraph, close it.
	} else {
		// clean up HTML tag uses

		// create an array of paragraphs and walk through it
		$out = preg_split("/<p/i",$body);
		while (list($key,$value) = each($out)) {
			$value = trim($value);

			// if this is an empty line, skip it.
			if (!mb_ereg("[^[:space:]]", $value)) continue;

			if (!mb_ereg("^[^<>]*>", $value))
				$value = "<p>\n$value"; // if a non-empty line doesn't start with an incomplete tag, put an opening <p> tag in front of it. (the "<p" characters of the opening <p> tags were removed by preg_split().)
			else {
				if (mb_ereg(">[[:alnum:]]",$value)) {
					// if the closing ">" character of a tag is followed immediately by an alphanumeric character, separate them with a newline.
					$brpos = strpos($value, ">");
					$value = substr_replace($value,">\n",$brpos,1);
				}
				// the string begins with an incomplete tag - meaning it used to be the beginning of the paragraph. add the missing "<p" characters.
				$value = "<p".$value;
			}
			// if there is no closing paragraph tag, add one
			if (!mb_eregi("</p>", $value)) $value .= "\n</p>";

			// trim off whitespace and separate from the next paragraph by a blank line.
			$newbody .= trim($value)."\n\n";
		}
	}
}

// set $body to the new, formatted body string.
$body = $newbody;

include "start_page.php";
// start the form. set the encoding type attribute of the form to allow for file uploads.
print start_form("edit_story.php", array("enctype"=>"multipart/form-data"));
print hidden_field("story_id",$story_id);
print start_table();
print table_row("<b>Headline</b>", text_field("headline",$headline,50));

// set up arrays used in the publish date select fields
$years[""] = "";
$months[""] = "";
$days[""] = "";
$years[2000] = 2000;
$years[2001] = 2001;
$years[2002] = 2002;
$years[2020] = 2020;
$years[2021] = 2021;
$years[2022] = 2022;
for ($i = 1; $i <= 12; $i++) { $months[$i] = $i; }
for ($i = 1; $i <= 31; $i++) { $days[$i] = $i; }

print table_row("<b>Publish Date</b>", select_field("publish_yr", $years, $publish_yr) . select_field("publish_mn", $months, $publish_mn)
	. select_field("publish_dy", $days, $publish_dy));
print table_row("<b>Subtitle</b>", text_field("subtitle",$subtitle,50));
print table_row("<b>Summary</b>", textarea_field("summary",$summary,60,3));
print table_row("<b>Body</b>", textarea_field("body",$body,60,10));
print table_row("<b>Submit Body File</b>", file_field("bodyfile"));
print table_row("<b>Byline Prefix</b>", text_field("byline_prefix",$byline_prefix,20,20));
print table_row("<b>Author</b>", db_select_field("author_id", "authors", "author_id", "author", "author", $author_id)
	. "&nbsp;" . anchor_tag("edit_author.php","Create New Author Entry"));
print table_row("<b>Stage</b>", db_select_field("stage_id", "content_stages", "stage_id", "stage", "stage_id", $stage_id));
print end_table();
print paragraph(submit_field("submit","Upload Body File"), submit_field("submit","Save Changes"), reset_field());
print end_form();

$links = "";

// if this is an existing story, add links to the navigational links printed below to allow the user to preview the story or review its history.
if (!empty($story_id))
	$links = anchor_tag("../netsloth/story.php?story_id=$story_id"
			, "Preview Story"
			, array("target"=>"preview")
		)
		."&nbsp;|&nbsp;"
		.anchor_tag("story_history.php?story_id=$story_id"
			, "Story History"
		)
		."&nbsp;|&nbsp;";

print paragraph($links, anchor_tag("index.php","Main Page"));

include "end_page.php";

?>
