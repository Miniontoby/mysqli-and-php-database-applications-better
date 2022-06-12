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
Name: functions.php
Purpose: This script defines functions used by this application.

It is accessed by an include statement in the standard header file (header.php).

*/


// void display_childs ([int topic_id [, int level]])
// This function displays child topics for the topic_id given in
// the first argument, or 0 if no topic_id is supplied. If the
// second argument is empty, each child is displayed in an
// HTML table, flush left on the page; otherwise, the child is
// displayed as an item in an HTML unordered list. Typically,
// the first level of children of a topic are displayed in
// the table style, and deeper levels in the list style.
function display_childs ($topic_id=0, $level=0) {
	$child_count = 0;
	if (empty($topic_id)) $topic_id = 0;

	// retrieve topic records from the MySQL database having
	// this topic_id value in their parent_id column (i.e. those
	// for whom this topic is the parent_topic
	$query = "select topic_id, name, author, author_host, create_dt, description from topics where parent_id = $topic_id order by create_dt, topic_id";
        $result = safe_query($query);
	while (list($r_topic_id, $r_name, $r_author, $r_author_host, $r_create_dt, $r_description) = mysqli_fetch_row($result)) {
		if ($level) {
			// non-zero level - use unordered list format
			if (!$child_count) print "<ul>\n"; // this is the first child record - begin the list

			// begin the list item tag
			print "<li>";
		} else {
			// zero (first) level - print inside a table
			if (!$child_count) print "<b>Comments:</b><br>\n"; // this is the first child record: - print out a header

			print start_table();
			print " <tr bgcolor=skyblue>\n";
			print "  <td colspan=2 width=500>\n";
		}
		$child_count++;

		if ($r_author == "") $r_author = "[no name]";

		if ($r_topic_id != $topic_id) {
			print anchor_tag(
				"index.php?topic_id=$r_topic_id"
				, $r_name
			);
			print " by <b>$r_author</b>";
		} else {
			// this should never happen, but just in case -
			// don't print a link back to this topic
			print "$r_name by <b>$r_author</b>";
               	}

		print " ($r_author_host)";
		if ($level) {
			// not the first level - close the list item
			print "</li>\n";
		} else {
			// first level - close the table cell & row containing
			// the topic name & author, then print out the text
			// of the topic and close the table
			print "  </td>\n";
			print " </tr>\n";
			print table_row(
				table_cell("&nbsp;", array("width"=>2))
				, table_cell($r_description,array("width"=>498))
			);
			print end_table();
		}
		// display any child topics of this child, at the next
		// higher level
		display_childs($r_topic_id, $level+1);
	}
	if ($level && $child_count) {
		// if not the first level and at least one child was found,
		// an unordered list was begun - close it.
		print "</ul>\n";
	}
}

// array display_topic ([int topic_id [, int show_childs [, int level]]])
// This function retrieves information about the topic identified
// by the ID value in the first argument from the MySQL topics table
// and displays it.  If no topic_id is given, a list of root-level
// topics (topics whose topic_id values are in the root_id column
// of at least one topic in the database) is printed out
// and the function returns an empty array. Otherwise, the information
// about the topic is retrieved and printed out. Basic information
// about the topic (its name, parent ID, and root ID) is returned as an array.
function display_topic ($topic_id=0, $show_childs=1, $level=0) {
	if (empty($topic_id)) $topic_id = 0;

	$fields = array("topic_id", "parent_id", "root_id", "name", "description", "author", "author_host", "create_dt", "modify_dt");
	$query = "select distinct current." . implode(", current.", $fields);
	if (!$topic_id)	{
		// no topic_id given - get all root topics
		$query .= " from topics current, topics child where current.topic_id = child.root_id";
		$result = safe_query($query);
		if (!$result) print subtitle("ERROR! result = $result");
		else {
			while ($row = mysqli_fetch_array($result)) {
				// print the name of each topic as
				// a link to this script, passing in
				// the topic_id
				print paragraph(anchor_tag(
					"index.php?topic_id=".$row["topic_id"]
					, $row["name"]
				));
			}
		}
		return array();
	}

	// get the names of the immediate parent topic
	// and the ultimate parent (the 'root' topic),
	// if either exist (the left join is used to ensure
	// that data about the current topic is returned
	// regardless)

	$query .= ", parent.name as parent_name, root.name as root_name from topics current left join topics as parent on current.parent_id = parent.topic_id left join topics as root on current.root_id = root.topic_id where current.topic_id = $topic_id";
	$result = safe_query($query);
	if (!$result) {
		print subtitle("ERROR! result = $result");
		return array();
	}
	list($topic_id, $parent_id, $root_id, $name, $description , $author, $author_host, $create_dt, $modify_dt, $parent_name, $root_name) = mysqli_fetch_row($result);

	if ($author == "") $author = "[no name]";

	if ($root_id != $topic_id && $root_id != $parent_id) {
		// if the root topic is something other than the current topic
		// or its immediate parent, print out its name as a link
		// to it
		if ($root_name == "") $root_name = "[no topic name]";
		print paragraph(
			"<b>root:</b>"
			, anchor_tag("index.php?topic_id=$root_id"
				, $root_name
			)
		);
	}
	if (!empty($parent_name)) {
		// if an immediate parent was found, print out its name
		// as a link to it
		print paragraph(
			"<b>parent:</b>"
			, anchor_tag("index.php?topic_id=$parent_id"
				, $parent_name
			)
		);
	}

	// print out the current topic
	print paragraph("<b>$name</b> by <b>$author</b> ($author_host) on <b>$create_dt</b>");
	print paragraph($description);

	if ($show_childs) {
		// print out a link to where the user to reply to
		// the current topic
		print paragraph(
			anchor_tag("write_topic.php?topic_id=$topic_id"
				, "<b>Reply to this</b>"
			)
		);

		// now display any children of the current topic
		print paragraph(display_childs($topic_id, $level));
	}

	// return information retrieved about the current topic
	return array($root_id, $parent_id, $name);
}

// int create_topic ([string name [, string author [, string description [, int parent_topic_id [, int root_topic_id]]]]])
// This function will attempt to use the information in its arguments
// to create a new record in the topics database table. The ID number
// of the new record (automatically assigned by MySQL), or zero if the
// insert fails, is returned.
function create_topic ($name="[no name]", $author="[no author]", $description="[no comments]", $parent_id=0, $root_id=0) {
	global  $REMOTE_ADDR, $mylink;
	// REMOTE_ADDR is a global variable defined by Apache, set to the IP address of the user's machine. this is used
	// to somewhat identify users beyond the information they enter about themselves. note that everyone behind a firewall
	// will appear to be coming from the same IP, and that networks doing dynamic IP assignment will make the same
	// user appear to be coming from different IPs. this value should only be taken as a clue, not proof.

	// run the topic name, description, and author through the cleanup_text() function (defined in /book/functions/base.php)
	// to remove HTML tags and other special characters.
	$name = cleanup_text($name);
	$description = cleanup_text($description);
	$author = cleanup_text($author);

	// insert the new record into the topics table
	$query = "insert into topics (name,description, parent_id, root_id, author, author_host) values ('$name', '$description', $parent_id, $root_id, '$author', '{$REMOTE_ADDR}')";
	$result = safe_query($query);
	if (!$result) print subtitle("hey! insert failed");

	// get the ID value of the newly-created record
	$topic_id = mysqli_insert_id($mylink);

	if (!empty($topic_id)) {
		if ($root_id == 0) {
			// if the root_id is zero, that means that this topic is itself a root topic. now that we
			// know what its ID, set the root_id column of its database record to that ID value
			// (a root topic is its own root)
			safe_query("update topics set root_id = $topic_id where topic_id = $topic_id and root_id = 0");
		}
	} else {
		print subtitle("Hey! that didn't work. $topic_id");
		return false;
	}
	return $topic_id;
}
?>
