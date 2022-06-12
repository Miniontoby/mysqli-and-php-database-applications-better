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
Name: age_results.php
Purpose: This script prints detailed information about answers to a question
in the survey, broken out by age range of the respondents.

It is accessed by an include statement in complex_results.php.

The script assumes that an array variable $answers has been defined,
containing the text of each answer to the question and the number of
responses for that answer.

*/

// begin the results table.
print <<<EOQ
<p>
<b>By age:</b>
<br>
<table border=1 width="100%">
EOQ;

// begin the set of column header cells.
$answer_cells = table_cell("<b>Answer</b>");

// get a predefined set of age ranges from the database and print them out as column headers for the results table.
$result = safe_query("select age_range from age_ranges order by min_age");
$age_ranges = array();
while (list($age_range) = mysqli_fetch_array($result)) {
	// initialize the number of votes in this age range at 0
	$age_ranges[$age_range] = 0;

	$answer_cells .= table_cell("<b>$age_range</b>");
}
// print out column headers for the results table.
print table_row($answer_cells);

// walk through the list of answers for this question
reset($answers);
while (list($answer_id,$arr) = each($answers)) {
	$answer = $arr["answer"];
	$atotal = $arr["votes"];

	// make a copy of the $age_ranges array built above to be modified with results for this answer
	$this_range = $age_ranges;

	// get the number of votes by age range for this answer
	$aquery = "select ar.age_range, count(r.user_id) as agetot from age_ranges ar, responses r, users u where r.answer_id = $answer_id and r.user_id = u.user_id and u.age >= ar.min_age and u.age <= ar.max_age group by ar.age_range";
	$aresult = safe_query($aquery);

	while (list($age_range, $agetot) = mysqli_fetch_array($aresult)) {
		$this_range[$age_range] = $agetot;
	}

	// begin list of data cells for this answer with the text
	// of the answer.
	$valuecells = table_cell($answer);

	reset($this_range);
	while (list($age_range,$votes) = each($this_range)) {
		// for each age range, if there are more than 0 total votes for the answer and more than 0 votes for
		// the age range, then get the number of answers for  the age range a percentage of the total.
		// otherwise, display a blank space (&nbsp;) to fill out the cell.
		if ($atotal > 0 && $votes > 0) {
			// get the number of votes for this age range as a decimal fraction of the total
			$share = ($votes * 1.0) / ($atotal * 1.0);

			// format the percentage to a maximum of 1 decimal place. don't display the decimal
			// value if it is zero (i.e. "20%" or "20.1%", but not "20.0%").
			$pcnt = (intval($share * 1000)/10)."%";
		} else {
			$share = 0;
			$pcnt = "&nbsp;";
		}

		// add the share of votes for this age range to the list of data cells for this answer.
		$valuecells .= table_cell($pcnt, array("align"=>"right"));
	}

	// print out the data cells for this answer.
	print table_row($valuecells);
}
?>
</table>
</p>
