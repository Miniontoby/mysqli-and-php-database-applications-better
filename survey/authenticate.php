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
Name: authenticate.php
Purpose: This script uses HTTP authentication to check a user's name
and password against the survey_admin database table, which contains
the users authorized to administrate the survey. It requires that PHP 
is running as an Apache module. 

This script is accessed by an include statement at the top of each
admin page of this example. Because it uses HTTP headers to get the
user name & password, it must be included before any output is sent
to the user's browser - even a space or blank line.

This script uses the db_authenticate() function (defined in 
/book/functions/basic.php).  For more information about PHP authentication, 
see the comments in that function, and the authenticate.php script 
in the Guestbook2K example (/book/guestbook2k/authenticate.php).

*/
if(strstr(strtolower(PHP_OS),"win") && strtolower(PHP_OS) != "darwin")
{
	include "win_authenticate.php";
	return TRUE;
}


db_authenticate("survey_admin"
	,"Survey Administration"
	,"You must enter a valid name & password to access this function"
);
print "<h5>Editing as $PHP_AUTH_USER</h5>\n";
?>
