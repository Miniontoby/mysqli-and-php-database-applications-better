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
Name: results.php
Purpose: This is the main results page of the application. It displays
the votes for each answer to each question in the survey, as a percentage
of the total and in bar graph form.

It is accessed from links on the main survey page (index.php),
the voting confirmation page (thanks.php), and the detailed results
page (complex_results.php).

*/

include "header.php";

$page_title = "Survey Results";
include "start_page.php";

print start_table();

// get a list of questions and the total number of votes for all answers
// for each question
$qquery = "select q.question, q.question_id, count(r.user_id) as total from questions q left join answers a on q.question_id = a.question_id left join responses r on a.answer_id = r.answer_id group by q.question_id";
$qresult = safe_query($qquery);
while (list($question, $question_id, $total) = mysqli_fetch_array($qresult)) {
	// display each question as a link to the detailed results page
	// for that question.
	print table_row(
		table_cell("<b>".anchor_tag("complex_results.php?question_id="
						.$question_id
					,$question
				)
				."</b>"
			, array("colspan"=>4)
		)
	);

	// get a list of all answers for this question, along with the
	// number of votes for each answer.
	$aquery = "select a.answer, a.answer_id, count(r.user_id) as votes from answers a left join responses r on a.answer_id = r.answer_id where a.question_id = $question_id group by a.answer_id having votes > 0 order by votes desc ";
	$aresult = safe_query($aquery);
	while (list($answer, $answer_id, $votes) = mysqli_fetch_array($aresult)) {
		// calculate the number of votes for each answer as
		// a decimal fraction of the total number of votes
		// for the question.
		if ($total > 0) {
			// don't bother calculating if there are no votes.
			// we'd just get a divide-by-zero error anyway.
			$share = ($votes * 1.0) / ($total * 1.0);
		} else $share = 0;

		// format the share as a percentage with (at most)
		// one decimal place.
		$pcnt = intval($share * 1000)/10;

		// calculate the width of the image used as a bar graph,
		// in multiples of the arbitrary value of 300 pixels.
		$width = intval(300.0 * $share);

		// we can't specify a width of 0 for an image.
		if (!$width) { $width = 1; }

		// display the results for this answer.
		print table_row(
			"&nbsp;"
			, $answer
			, table_cell("$pcnt%", array("align"=>"right"))
			, image_tag("rainbow.gif"
				, array("height"=>10,"width"=>$width)
			)
		);
	}
}

print end_table();

include "end_page.php";

?>
