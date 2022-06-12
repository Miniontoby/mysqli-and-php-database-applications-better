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
Application: Survey
Described in: Chapter 9
Name: thanks.php
Purpose: This page writes a survey response to the database and prints
out the response as a confirmation, along with a link to the main
results page (results.php). It checks to see if the user has answered
the survey before, using the submitted email address and the Apache
global variables $REMOTE_ADDR and $REMOTE_HOST. If so, a notice
is printed out and the vote is not recorded. (Note: using $REMOTE_ADDR
and $REMOTE_HOST to uniquely identify users is problematic as best.
We include it only as an example.)

This script is accessed when the user presses the 'Submit Survey'
button in the survey form displayed by the main survey page (index.php).

*/


include("header.php");

$REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
set_method_variable_value($_POST, ['name', 'email', 'country', 'state', 'age', 'question_id', 'answer_id']);

// first, check to see if we have seen this user before.
$query = "select * from users where email='{$email}' or remote_addr = '{$REMOTE_ADDR}' or remote_host = '{$REMOTE_HOST}'";
$result = safe_query($query);
if (mysqli_num_rows($result) > 0) {
	print subtitle("Hey! you've done this already!");
	// get the ID of the user from the results of the query.
	$user_id = mysqli_result($result,0,"user_id");
} else {
	// make sure that age is an integer value, since the form
	// allows free entry by the user.
	$age = intval($age);

	// save information about the user to the database.
	$result = safe_query("insert into users (name, email, country, state, age, remote_addr, remote_host) values ('{$name}', '{$email}', '{$country}', '{$state}', {$age}, '{$REMOTE_ADDR}', '{$REMOTE_HOST}')");
	if (mysqli_affected_rows($mylink) == 0) {
		die("ack! insert into users failed: ".mysqli_errno($mylink).":".mysqli_error($mylink));
	}

	// get the ID of the new record in the users table
	// (automatically assigned by MySQL).
	$user_id = mysqli_insert_id($mylink);

	// $question_id[] and $answer_id[] are array variables from the form
	// on the survey page. walk through the list of questions.
	while (list($key,) = each($question_id)) {
		if ($answer_id[$key] != "") { // write non-blank responses to the database.
			safe_query("insert into responses (user_id, answer_id) values ({$user_id}, {$answer_id[$key]})");
		}
	}
}

$page_title = "Thanks!";
include "start_page.php";

print paragraph("<b>Thank you. Here are your answers:</b>");

// print out information about the user
print "<p>\n";
$result = safe_query("select * from users where user_id = {$user_id}");
$row = mysqli_fetch_array($result);
while (list($field,$value) = each($row)) {
	// skip housekeeping fields
	if (mb_ereg("_",$field) == 0 && intval($field) == 0 && $field != "0") {
		print "<b>" . ucfirst($field) . ":</b> $value<br>\n";
	}
}
print "</p>\n";

// print out the user's responses to the survey questions.
$result = safe_query("select q.question, a.answer from questions q, answers a, responses r where r.user_id = {$user_id} and r.answer_id = a.answer_id and a.question_id = q.question_id order by question");
while ($row = mysqli_fetch_array($result)) {
	print "<b>{$row['question']}</b> {$row['answer']}<br>\n";
}
print "</p>\n";

// print out a link to the main results page.
print paragraph(anchor_tag("results.php","See the results"));

include "end_page.php";

?>
