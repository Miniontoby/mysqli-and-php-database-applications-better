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
Name: functions.php
Purpose: This script defines functions used by this application.

It is accessed by an include statement in header.php.

*/

// string weekstart ([string date])
// This function returns SQL to determine the beginning date of the
// week that contains the date specified in the first argument.
// if no date is given, the current date is used. if the first
// argument is "create_dt", this value is used as a literal
// value, to get the weekdate of values in the create_dt field
// of the responses table.
function weekstart ($when="") {
	if (empty($when)) { $when = "now()"; }
	elseif ($when != "create_dt") { $when = "'$when'"; }
	return "from_days(to_days($when)-dayofweek($when) + 1)";
}

// array country_list (void)
// This function returns an array containing an initial blank entry
// followed by a list of all the countries in the countries database table.
function country_list ()
{
	$countries[""] = "";
	$countries = array_merge($countries
		,db_values_array("countries","country")
	);
	return $countries;
}

// array state_list (void)
// This function returns an array containing an initial blank entry
// followed by a list of US states, as returned by the states()
// function (defined in /book/functions/basic.php).
function state_list ()
{
	$states[""] = "";
	$states = array_merge($states, states());
	return $states;
}

// int fetch_question ([int question_id])
// This function uses the fetch_record() function (defined in
// /book/functions/db.php) to get information about a question
// from the database and set the values returned as global
// variables.
function fetch_question ($question_id="") {
	if (empty($question_id)) { $question_id = 0; }
	$result = fetch_record("questions","question_id",$question_id);
	return $result;
}

// int fetch_user ([int user_id])
// This function uses the fetch_record() function to get information
// about a user from the database and set the values returned as global
// variables.
function fetch_user ($user_id="") {
	if (empty($user_id)) { $user_id = 0; }
	$result = fetch_record("users","user_id",$user_id);
	return $result;
}

?>
