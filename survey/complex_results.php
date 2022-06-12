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
Name: complex_results.php
Purpose: This script prints out statistical information regarding
the answers to a given question.

It is accessed from links displayed by the main results page (results.php).
The $question_id variable is set to the database ID of the question to be
displayed.

If the script is accessed by the user directly, or with an invalid
$question_id value, a list of questions is displayed as links back
to this page.

*/

include "header.php";

$page_title = "Complex Survey Results";
include "start_page.php";

set_method_variable_value($_GET, ['question_id']);
if (empty($question_id) || intval($question_id) == 0) $question_id = "";
else {
	// this *could* be a valid question ID - make sure it really is one.

	// get information about the question from the database, along
	// with the total number of votes submitted for the question.
	$query = "select q.question, q.question_id, count(r.user_id) as total from questions q left join answers a on q.question_id = a.question_id left join responses r on a.answer_id = r.answer_id where q.question_id = $question_id group by q.question_id";
	$result = safe_query($query);
	if (!$result) $question_id = ""; // query didn't work - treat the question ID as invalid
	else list($question, $question_id, $total) = mysqli_fetch_array($result);
}

if (empty($question_id)) {
	// invalid or no question ID - print out a list of questions
	// as links back to this page.
	print subtitle("Pick a question:");
	$result = safe_query("select question_id, question from questions");
	while (list($question_id, $question) = mysqli_fetch_array($result)) {
		print anchor_tag("complex_results.php?question_id=$question_id"
				, $question
			)
			."<br>\n"
		;
	}
} else {
	// get a list of answers for this question, along with the total
	// number of votes for each answer
	$query = "select a.answer, a.answer_id, count(r.user_id) as votes from answers a left join responses r on a.answer_id = r.answer_id where a.question_id = $question_id group by a.answer_id having votes > 0 order by votes desc ";
	$result = safe_query($query);

	// build the $answers array variable, a two-dimensional array
	// containing the text and total number of votes for each answer.
	// this array is used in calculations by the scripts included below.
	while (list($answer, $answer_id, $votes) = mysqli_fetch_array($result)) {
		$answers[$answer_id]["answer"] = $answer;
		$answers[$answer_id]["votes"] = $votes;
	}
	print paragraph("<b>$question</b> ($total total votes)");

	// display results broken out by age ranges
	include("age_results.php");

	// display results broken out by country
	include("country_results.php");

	// display results broken out by US state
	include("state_results.php");

}

// print out link back to main results page.
print paragraph(anchor_tag("results.php","Back to Overall Results"));

include "end_page.php";

?>
