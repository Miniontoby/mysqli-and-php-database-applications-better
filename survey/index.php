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
Name: index.php
Purpose: This is the main page of the survey application. It prints
out the survey form (which posts to thanks.php), as well as a link
to the main results page (results.php).

It is accessed directly by the user.

*/

include "header.php";

include "start_page.php";

?>

<p>
Thanks for filling out the survey. Be sure to fill out all the questions,
and become eligible for our weekly prize drawings!
Please, only one entry per person.
</p>

<p>
<a href="results.php">See Current Results</a>
</p>

<?php

// begin the survey form.
print start_form("thanks.php");

// get the current survey questions from the database and display
// them to the user for voting.
print subtitle("Questions About Life");

$query = "select question_id, question from questions q order by question_id";
$result = safe_query($query);

// set the name of each question and each answer field
// in the "field[]" format. PHP will treat the values
// of these fields as arrays when the form is submitted.
// we start the field index at 1 to avoid any problems
// with the index seeming to be empty.
$i = 1;
while (list($question_id, $question) = mysqli_fetch_row($result)){
	// use the db_radio_field() function (defined in
	// /book/functions/forms.php) to construct a list
	// of radio fields for each answer to the question.
	print paragraph(
		"<b>$question:</b><br>"
		, hidden_field("question_id[$i]", $question_id)
		, db_radio_field("answer_id[$i]"
			, "answers", "answer_id", "answer", "answer_id"
			, "" // no matching value
			, "question_id = $question_id"
		)
	);
	$i++;
}

// print out demographic questions about the user.
print subtitle("Questions About You");

print start_table();

print table_row("<b>Name:</b>", text_field("name","",40));
print table_row("<b>Email:</b>", text_field("email","",40));
print table_row("<b>Age:</b>", text_field("age","",5));
print table_row("<b>Country:</b>", select_field("country", country_list()));
print table_row("<b>State (if US):</b>", select_field("state", state_list()));

print end_table();

print paragraph(
	submit_field("submit","Submit Survey")
	, reset_field()
);

// end the survey form.
print end_form();

include "end_page.php";

?>
