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
Application: Problem Tracking
Described in: Chapter 13
Name: print_problem_history.php
Purpose: This script retrieves history information from the database
for a given call and displays it.

It is accessed by an include statement in the edit_problem.php
and problem_status.php scripts.

*/

// if $problem_id is empty, nothing will be displayed, but at least
// setting it to 0 will keep the query from breaking.
if (empty($problem_id)) { $problem_id = 0; }

$result = safe_query("select h.*, date_format(h.entry_dt, '%Y-%c-%e %l:%i %p') as human_entry_dt, et.entry_type, s.source 
	from history h left join entry_types et on h.entry_type_id = et.entry_type_id left join sources s on h.source_id = s.source_id
	where h.problem_id = $problem_id
	order by h.entry_dt desc");
$i = 0;
while ($row = mysqli_fetch_array($result))
{
	// if $staff_name is not set, the customer is looking at this.
	// don't show him 'private' (internal eyes-only) notes.
	if (empty($staff_name) && $row["entry_type"] == "private")
	{
		continue;
	}
	if ($i == 0)
	{
		// we want to print out the table header only once,
		// and only if there is at least one row.
		// do it when processing the first row from the
		// result set.
		print start_table(array("width"=>"100%"));
		print table_row("<b>History</b>");
		print table_row("");

		// don't print out a header for the entry_type column
		// if this is the customer
		print table_row("<b>Entry Date</b>"
			,(empty($staff_name) ? "" : "<b>Entry Type</b>")
			,"<b>Entered By</b>"
			,"<b>Source</b>"
			,"<b>Notes</b>"
		);
	}
	$i++;

	// don't print out the entry_type field if this is the customer
	print table_row($row["human_entry_dt"]
		, (empty($staff_name) ? "" : $row["entry_type"])
		, $row["entered_by"]
		, $row["source"]
		, $row["notes"]
	);
}
if ($i > 0)
{
	// at least one row was found, so the table was opened -
	// close it.
	print end_table();
}
?>
