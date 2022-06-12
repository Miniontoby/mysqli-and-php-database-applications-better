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
Application: Guestbook2K
Described in: Chapter 8
Name: header.php
Purpose: This file is called at the beginning of all the pages in this
example. It includes the standard set of functions used by all our examples,
connects to a MySQL database, and defines functions used by this example.

*/

include "../functions/charset.php";
include "../functions/basic.php";
dbconnect("guestbook2k");
set_method_variable_value($_GET);
set_method_variable_value($_POST);

// global variables

$limit = 2;

// function definitions

// void print_entry (array row [, string preserve] [, string ...])
// Prints out a guestbook entry. The first argument is expected be a row
// from a MySQL result set, but could be any valid array. The second
// argument is passed to cleanup_text() and controls the stripping-out
// of HTML tags.  The names of the fields to be printed are passed
// in as a variable number of arguments following the first two.
function print_entry($row,$preserve="") {
	// walk through any arguments passed in after the first two
	$numargs = func_num_args();
	for ($i = 2; $i < $numargs; $i++) {
		$field = func_get_arg($i);

		// This will transform a label string to a valid database
		// field name - e.g., "Last Name" becomes "last_name"
		$dbfield = str_replace(" ", "_", strtolower($field));

		$dbvalue = cleanup_text($row[$dbfield],$preserve);
		$name = ucwords($field);
		print "<tr>\n<td valign=top align=right><b>{$name}:</b></td>\n<td valign=top align=left>{$dbvalue}</td>\n</tr>\n\n";
	}
}

// void print_input_fields([string name [, string ...]])
// Print out a variable number of arguments, presumed to be the names
// of currently defined global variables, as HTML form input fields.
function print_input_fields() {
	$fields = func_get_args();
	while (list(,$field) = each($fields)) {
		print " <tr>\n";
		print "  <td valign=top align=right><b>" . ucfirst($field) . ":</b></td>\n";
		print "  <td valign=top align=left><input type='text' name='{$field}' size='40' value=''></td>\n";
		print " </tr>\n\n";
	}
}

// string create_entry (string name, string location, string email, string url
// 	, string comments)
// Validate and insert a guestbook entry into the database. If all validation
// tests are passed, prints out a confirmation; if not, prints out error
// messages. Returns an empty string or relevant error messages.
function create_entry($name, $location, $email, $url, $comments) {
	// remove all HTML tags, and escape any other special characters
	$name = cleanup_text($name);
	$location = cleanup_text($location);
	$email = cleanup_text($email);
	$url = cleanup_text($url);
	$comments = cleanup_text($comments);

	// start out with an empty error message. as validation tests fail,
	// add errors to it.
	$errmsg = "";
	if (empty($name)) $errmsg .= "<li>you have to put in a name, at least!</li>\n";

	// do a very simple check on the format of the email address
	// supplied by the user. an email address is required.
//	if (empty($email) || !mb_eregi("^[A-Za-z0-9\_-]+@[A-Za-z0-9\_-]+.[A-Za-z0-9\_-]+.*", $email))
	if (empty($email) || !validate_email($email))
		$errmsg .= "<li>$email doesn't look like a valid email address</li>\n";
	else {
		// if the format is OK, check to see if this user has already
		// signed the guestbook. multiple entries are not allowed.
		$query = "select * from guestbook where email = '$email'";
		$result = safe_query($query);
		if (mysqli_num_rows($result) > 0) $errmsg .= "<li>$email has already signed this guestbook.</li>\n";
	}

	// perform a very simple check on the format of the url supplied
	// by the user (if any)
	if (!empty($url) && !mb_eregi("^http://[A-Za-z0-9\%\?\_\:\~\/\.-]+$",$url))
		$errmsg .= "<li>$url doesn't look like a valid URL</li>\n";

	if (empty($errmsg)) {
		$query = "insert into guestbook (name,location,email,url,comments,remote_addr) values "
			. "('{$name}', '{$location}', '{$email}', '{$url}', '{$comments}','{$_SERVER['REMOTE_ADDR']}')";
		safe_query($query);

		print "<h2>Thanks, $name!!</h2>\n";
	} else
		print "<p><font color=red><b><ul>{$errmsg}</ul>Please try again</p>";
	return $errmsg;
}

// int select_entries ([int offset])
// Select a set of entries from the guestbook. The number of entries selected
// is determined by the value of the global variable limit.  The offset
// argument determines where to start - the default value is zero, meaning
// the first record. Entries are retrieved in descending order of the date
// they were created. Return the mysql data set identifier for the rows
// retrieved.
function select_entries ($offset=0) {
	global $limit;
	if (empty($offset)) $offset = 0;

	$query = "select *, date_format(created,'%e %M, %Y %h:%i %p') as entry_date from guestbook order by created desc limit {$offset}, {$limit}";
	$result = safe_query($query);

	return $result;
}

// void nav ([int offset [, string this_script]])
// Print out navigational links for moving through entries in the guestbook.
// The first argument indicates where to start - the default value is zero,
// meaning the first (most recent) record. The second argument is the name
// of the script to use in the link - if empty, the value of the predefined
// global variable PHP_SELF will be used - this will be the name of the file
// being displayed to the user (i.e., if bla.php includes display.php, which
// includes bottom.php, which calls this function, PHP_SELF will be "bla.php").
function nav ($offset=0, $this_script="") {
	global $limit;
	global $PHP_SELF;

	if (empty($this_script)) $this_script = $PHP_SELF;
	if (empty($offset)) $offset = 0;

	// get the total number of entries in the guest book -
	// we need this to know if we can go forward from where we are
	$result = safe_query("select count(*) from guestbook");
	list($total_rows) = mysqli_fetch_array($result);

	print "<p>\n";
	if ($offset > 0) // if we're not on the first record, we can always go backwards
		print "<a href='{$this_script}?offset=" . ($offset-$limit) . "'>&lt;&lt;Previous Entries</a> &nbsp; ";

	if ($offset+$limit < $total_rows) {
		// offset + limit gives us the maximum record number
		// that we could have displayed on this page. if it's
		// less than the total number of entries, that means
		// there are more entries to see, and we can go forward
		print "<a href='{$this_script}?offset=" . ($offset+$limit) . "'>Next Entries&gt;&gt;</a> &nbsp; ";
	}
	print "</p>\n";
}


?>
