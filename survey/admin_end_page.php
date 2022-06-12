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
Name: admin_end_page.php
Purpose: This script displays a link back to the main admin page (admin.php)
and then includes end_page.php to close out the HTML page.

It is accessed by an include statement at the end of all admin pages
other than the main one.

*/
?>

<p>
<a href="admin.php">Admin Page</a>
</p>

<?php include("end_page.php"); ?>
