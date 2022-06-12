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
Name: admin_questions.php
Purpose: This script allows the user to edit both the contents of the question
and the answers. It allows for the following:
-- Creating a new question
-- Editing existing questions, including answers
-- Deleting questions

It is accessed in 6 circumstances:

- The user has clicked on the 'Edit survey questions' link on the main
  admin page (admin.php) or the 'Return to Question List' link displayed
  by this page when editing a specific question. In this case, the $submit
  and $question_id variables have no value, and the script
  displays a list of existing questions as links back to this page for
  editing, as well as a blank form allowing the user to create a new
  question with answers.

- The user has clicked on a link to a specific question, as displayed
  by this script. In this case, the $question_id variable is set to the
  ID of the record in the MySQL questions database table corresponding to
  the question to be edited. The script displays the text of the question
  in a form for editing, along with fields containing answers to the question
  that have already been defined and blank fields for creating new answers
  (up to a total of 10 answers).

- The user has pressed the 'Save Changes' button in the form displayed
  by this page when editing or creating a question. In this case, the
  $submit variable is set to "Save Changes", and the $question_id variable
  is set to the database ID of the question being edited, or an empty string
  if this is a new question. The script will attempt to write the submitted
  information about a question and its answers to the database.  It then sets
  the $question_id variable to an empty string, causing the script to display
  its default case (see the first circumstance).

- The user has pressed the 'Delete Question' button displayed by this page
  when editing a question. In this case, the $submit variable is set to
  "Delete Question", and the $question_id variable is set to the database
  ID of the question to be deleted. The script will display a form asking
  for confirmation of the delete request and then exit.

- The user has pressed the 'Yes, Dammit' button in the confirm-delete form
  displayed by this script. In this case, $submit is set to "Yes, Dammit",
  and the script will delete the question and its answers from the database.
  It then sets $question_id to an empty string, causing the script to
  display its default case.

- The user has pressed the 'Whoops, Never Mind' button in the confirm-delete
  form displayed by this script. In this case, $submit is set to
  "Whoops, Never Mind", and no action is taken. The script will set
  $question_id to an empty string, returning the script to its default case.

This script will not run unless the user has successfully logged in.

*/

include "header.php";
include "authenticate.php";

$page_title = "Survey Admin: Edit Questions";
include "start_page.php";

set_method_variable_value($_GET, ['what', 'question_id']);
set_method_variable_value($_POST, ['submit', 'question_id', 'question', 'answer_text', 'answer_id']);

if ($submit == "Save Changes") {
	// update existing question or create new one
	$question = cleanup_text($question);

	if (empty($question_id)) {
		// if we don't have a value for $question_id, this must
		// be a new question. create a record in the questions
		// table.
		$query = "insert into questions (question) values ('$question')";
		safe_query($query);

		// get the ID value of the new record (automatically assigned
		// by MySQL).
		$question_id = mysqli_insert_id($mylink);

		if (empty($question_id)) die(subtitle("Error! Query insert failed: $query"));
		else echo "Created question with success!<br>";
	} else {
		// if we do have a value in $question_id, that means a record
		// for this question already exists in the database.
		// update it.
		$query = "update questions set question='$question' where question_id = $question_id";
		safe_query($query);
	}

	// update or create answers for this question, up to a maximum of 10. the form will pass in two arrays: $answer_text[] contains the
	// text of the answers, and $answer_id[] the database ID of the corresponding record in the answers table (or 0 if this is a new
	// answer). the keys of the two arrays correspond - e.g., $answer_text[1] is the text of the answer record whose ID is in $answer_id[1].
	for ($i = 1; $i <= 10; $i++) {
		if (empty($answer_text[$i])) {
			if (!empty($answer_id[$i]))
				$query = "delete from answers where answer_id = " . $answer_id[$i];
				// if the text for an existing answer is set to blank, delete it.
		} else {
			$answer = cleanup_text($answer_text[$i]);
			if (empty($answer_id[$i]))
				$query = "insert into answers (question_id, answer) values ($question_id, '$answer')";
				// if we have no ID for the answer, it doesn't exist yet. create a new record in the answers table.
			else
				$query = "update answers set question_id = $question_id, answer = '$answer' where answer_id = {$answer_id[$i]}";
				// if we do have an ID, the answer is already in the answers table. update it.
			safe_query($query);
		}
	}
} elseif ($submit == "Delete Question") {
	// make administrator confirm the deletion.
	print paragraph(
		start_form("admin_questions.php")
		, "Delete question #$question_id ('$question')?<br>"
		, hidden_field("question_id", $question_id)
		, hidden_field("question", $question)
		, submit_field("submit", "Yes, Dammit")
		, submit_field("submit", "Whoops, Never Mind")
		, end_form()
	);
	exit;
} elseif ($submit == "Yes, Dammit") {
	// administrator has confirmed the deletion - do it
	safe_query("delete from answers where question_id = $question_id");
	safe_query("delete from questions where question_id = $question_id");
	print subtitle("Deleted question #$question_id ($question)");
	print "<hr>\n";
}

// set $question_id to an empty string to display master list of questions
if (!empty($submit)) $question_id = "";

if (empty($question_id)) {
	// if no particular question is identified, print out a list of
	// existing questions as links back to this page for editing.

	$question_id = "";
	print subtitle("Current Questions");
	$result = safe_query("select question_id, question from questions");
	while (list($qid,$qtxt) = mysqli_fetch_array($result)) {
		print anchor_tag("admin_questions.php?what=edit"
				."&question_id=$qid"
			,$qtxt
		);
		print "<br>\n";
	}

	// set the $question variable to an empty string, since the
	// form should be empty for creating a new question. ($question
	// would have a value if we had saved or deleted a question
	// above.)
	$question = "";

	// set the form title to indicate the action the user can perform
	$qform_title = "Add A Question";
} else {
	// if the ID of a question is passed in, retrieve its information
	// from the database for editing.
	fetch_question($question_id);

	// set the form title to indicate the action the user can perform
	$qform_title = "Edit A Question : $question_id";
}

print subtitle($qform_title);

print start_form("admin_questions.php");

print paragraph("<b>Question:</b>", text_field("question",$question,60), hidden_field("question_id", "$question_id"));

print <<<EOQ
<p>
<b>Answers:</b>
<br>
EOQ;

// print form elements for up to 10 answers to the question.
$acount = 0;
if ($question_id > 0) {
	$result = safe_query("select answer_id, answer from answers where question_id=$question_id order by answer_id");
	while (list($aid,$atxt) = mysqli_fetch_array($result)) {
		// we increment the count first because we want the
		// first key value to be 1, not 0, to make sure that
		// the key will test as non-empty.
		$acount++;
		print text_field("answer_text[$acount]","$atxt",60);
		print hidden_field("answer_id[$acount]","$aid");
		print " ($aid)<br>\n";
	}
}
while ($acount < 10) {
	$acount++;
	print text_field("answer_text[$acount]","",60);
	print hidden_field("answer_id[$acount]",0);
	print "<br>\n";
}
print "</p>\n";

print paragraph(
	submit_field("submit", "Save Changes")
	, (empty($question_id) ? "" : submit_field("submit","Delete Question"))
	, reset_field()
);


if (!empty($question_id)) {
	print paragraph(
		anchor_tag("admin_questions.php","Return to Question List")
	);
}

print end_form();

include "admin_end_page.php";

?>
