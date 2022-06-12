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
Name: state_results.php
Purpose: This script prints out detailed information about answers to
a question in the survey, broken out by US states. It is different
from the other detailed results scripts in that the answers
are displayed as column headers, going horizontally across the page,
while the states are row headers, going vertically down the page.
This is because of the large number of states (as opposed to age ranges
or countries, assuming that most respondents will be from the US).

It is accessed by an include statement in complex_results.php.

The script assumes that an array variable $answers has been defined,
containing the text of each answer to the question and the number of
responses for that answer.

*/


// begin the results table.
print <<<EOQ
<p>
<b>By state:</b>
<br>
<table border=1 width="100%">
EOQ;

reset($answers);

// begin the list of column header cells.
$answercells = table_cell("<b>State</b>");

while (list($answer_id,$starr) = each($answers)) {
	// get the text of each answer and print it out as a column header.
	$answer = $starr["answer"];
	$answercells .= table_cell("<b>$answer</b>");
}

// print out column headers for the results table.
print table_row($answercells);

// get a list of US states specified by respondents, along with the total number of votes by state for each answer.
// if the state was not specified, group votes as either "didn't say" for respondents from the US, or "Outside US" for everyone else.
$query = "select ifnull(s.state, if(u.country is not null and u.country != '', 'Outside US', 'didn''t say')) as state, a.answer_id, count(r.user_id) as votes from answers a , responses r , users u left join states s on u.state = s.state where a.question_id = $question_id and a.answer_id = r.answer_id and r.user_id = u.user_id group by state, a.answer_id";
$result = safe_query($query);

$state_votes = array();
while (list($state, $answer_id, $votes) = mysqli_fetch_array($result)) {
	// record the number of votes for each answer by state, and build up the total number of votes per state.
	$state_votes[$state][$answer_id] = $votes;
	if (isset($state_votes[$state]["state_total"]))
		$state_votes[$state]["state_total"] += $votes;
	else
		$state_votes[$state]["state_total"] = $votes;
}

// walk through the list of states.
while (list($state,$starr) = each($state_votes)) {
	// begin the list of data cells with the name of the state.
	$valuecells = table_cell("<b>{$state}</b>");

	// get the total number of votes for this state.
	$state_total = $starr["state_total"];

	// walk through the list of answers for this question.
	reset($answers);
	while (list($answer_id,$arr) = each($answers)) {
		$votes = 0;
		if (isset($starr[$answer_id]))
			$votes = $starr[$answer_id];

		if ($state_total > 0 && $votes > 0) {
			// format the number of votes for this answer as a percentage of the total votes for the state
			$share = ($votes * 1.0) / ($state_total * 1.0);
			$pcnt = (intval($share * 1000)/10)."%";
		} else $pcnt = "&nbsp;"; // if no votes, display a blank space to fill out the cell.

		// add the share of votes for this answer to the list of data cells for this state.
		$valuecells .= table_cell($pcnt,array("align"=>"right"));
	}

	// print out the data cells for this state.
	print table_row($valuecells);
}
?>
</table>
</p>
