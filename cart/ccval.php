<?php

/************************************************************************
*
* CCVal - Credit Card Validation function.
*
* Copyright (c) 1999 Holotech Enterprises. All rights reserved.
* You may freely modify and use this function for your own purposes. You
* may freely distribute it, without modification and with this notice
* and entire header intact.
*
* This function accepts a credit card number and, optionally, a code for
* a credit card name. If a Name code is specified, the number is checked
* against card-specific criteria, then validated with the Luhn Mod 10
* formula. Otherwise it is only checked against the formula. Valid name
* codes are:
*
*    mcd - Master Card
*    vis - Visa
*    amx - American Express
*    dsc - Discover
*    dnc - Diners Club
*    jcb - JCB
*
* A description of the criteria used in this function can be found at
* http://www.beachnet.com/~hstiles/cardtype.html. If you have any
* questions or comments, please direct them to ccval@holotech.net
*
*                                          Alan Little
*                                          Holotech Enterprises
*                                          http://www.holotech.net/
*                                          September 1999
*
************************************************************************/


function CCVal($Num, string $Name = 'n/a') {
	// You can't get money from an empty card
	if (empty($Num)) return FALSE;

	// Innocent until proven guilty
	$GoodCard = TRUE;
	//print "<h4>pre-code: GoodCard is ".($GoodCard ? "TRUE" : "FALSE")."</h4>\n";

	//  Get rid of any non-digits
	$Num = mb_ereg_replace("[^[:digit:]]", "", $Num);

	//  Perform card-specific checks, if applicable
	switch ($Name) {
		case "mcd":
			$GoodCard = mb_ereg("^5[1-5].{14}$", $Num);
			break;
		case "vis":
			$GoodCard = mb_ereg("^4.{15}$|^4.{12}$", $Num);
			break;
		case "amx":
			$GoodCard = mb_ereg("^3[47].{13}$", $Num);
			break;
		case "dsc" :
			$GoodCard = mb_ereg("^6011.{12}$", $Num);
			break;
		case "dnc" :
			$GoodCard = mb_ereg("^30[0-5].{11}$|^3[68].{12}$", $Num);
			break;
		case "jcb" :
			$GoodCard = mb_ereg("^3.{15}$|^2131|1800.{11}$", $Num);
			break;
	}
	//print "<h4>pre-luhn: GoodCard is ".($GoodCard ? "TRUE" : "FALSE")."</h4>\n";

	//  The Luhn formula works right to left, so reverse the number.
	$Num = strrev($Num);

	$Total = 0;

	for ($x=0; $x<strlen($Num); $x++) {
		$digit = substr($Num,$x,1);

		//  If it's an odd digit, double it
		if ($x/2 != floor($x/2)) {
			$digit *= 2;

			// If the result is two digits, add them
			if (strlen($digit) == 2) $digit = substr($digit,0,1) + substr($digit,1,1);
		}

		// Add the current digit, doubled and added if applicable, to the Total
		$Total += $digit;
	}

	//  If it passed (or bypassed) the card-specific check and the Total is
	//  evenly divisible by 10, it's cool!
	//print "<h4>post-luhn: Total = $Total</h4>\n";

	if ($GoodCard && $Total % 10 == 0) return TRUE;
	else return FALSE;
}
?>
