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
Application: Content Management
Described in: Chapter 11
Name: admin_authenticate.php
Purpose: This script connects to the netsloth database as the default
user, and validates the current user's name and password against the
content_admin database table.

It is accessed by an include statement in header.php.

This code will not work unless PHP is running as an Apache module.
For more information about authentication, see the comments in
the Guestbook2K application.

*/

// dbconnect() and db_authenticate() are defined in /book/functions/basic.php
dbconnect("netsloth");

db_authenticate("content_admin", "Content Administration"); 
?>
