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
Name: print_problem_info.php
Purpose: This script prints out the main description of a call.

It is accessed by include statements in the create_call.php,
edit_problem.php, and problem_status.php scripts.

It assumes that the information about the call has already been
retrieved from the database, or supplied by a form. It also assumes
that it is being called inside an open HTML table.

*/

print table_row(table_cell("<b>Problem Description</b>",array("colspan"=>2)));
print_row("Entered by", $entered_by);
print_row("Source", $source);
print_row("Summary", $summary);
print_row("Problem", $problem);
?>
