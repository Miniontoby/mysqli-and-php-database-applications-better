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
Name: country_results.php
Purpose: This script prints detailed information about answers to a
question in the survey, broken out by the country of the respondents.

It is accessed by an include statement in complex_results.php.

The script assumes that an array variable $answers has been defined,
containing the text of each answer to the question and the number of
responses for that answer.

*/

// begin the results table.
print <<<EOQ
<p>
<b>By country:</b>
<br>
<table border=1 width="100%">
EOQ;

// begin the list of column header cells.
$answercells = table_cell("<b>Answer</b>");

// get a list of countries specified in survey responses. responses
// where the voter did not specify a country are lumped together as 'Other'.
$query = "select distinct if(u.country = '' or u.country is null, 'Other',u.country) as country from users u, responses r, answers a where u.user_id = r.user_id and r.answer_id = a.answer_id and a.question_id = $question_id order by country";
$result = safe_query($query);
while (list($country) = mysqli_fetch_array($result)) {
	// initialize the number of votes for this country at 0
	$countries[$country] = 0;

	$answercells .= table_cell("<b>$country</b>");
}

// print out column headers for the results table.
print table_row($answercells);

// walk through the list of answers for this question.
reset($answers);
while (list($answer_id,$arr) = each($answers)) {
	$answer = $arr["answer"];
	$atotal = $arr["votes"];

	// make a cop of the $countries array built above to be modified with results for this answer.
	$this_range = $countries;

	// get the number of votes by country for this answer.
	$aquery = "select if(u.country = '' or u.country is null, 'Other',u.country) as country, count(r.user_id) as countrytot	from responses r, users u where r.answer_id = $answer_id and r.user_id = u.user_id group by country order by country";
	$aresult = safe_query($aquery);

	while (list($country, $countrytot) = mysqli_fetch_array($aresult)) {
		$this_range[$country] = $countrytot;
	}

	// begin list of data cells for this answer with the text of the answer.
	$valuecells = table_cell($answer);

	reset($this_range);
	while (list($country,$votes) = each($this_range)) {
		if ($atotal > 0 && $votes > 0) {
			// for each country, if there are more than 0 total votes for the answer and more than
			// 0 votes for the country, then get the votes for this country as a percentage of the total.
			// otherwise, display a blank space to fill out the cell. (see age_ranges.php for notes about the formatting of the percentage.)
			$share = ($votes * 1.0) / ($atotal * 1.0);
			$pcnt = (intval($share * 1000)/10)."%";
		} else {
			$share = 0;
			$pcnt = "&nbsp;";
		}

		// add the share of votes for this country to the list of data cells for this answer.
		$valuecells .= table_cell($pcnt,array("align"=>"right"));
	}

	// print out the data cells for this answer.
	print table_row($valuecells);
}
?>
</table>
</p>
