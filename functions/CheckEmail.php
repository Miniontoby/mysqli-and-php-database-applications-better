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

// boolean validate_email ([string email address])

// This function validates the format of an email address in a rather
// exhaustive manner, based on the relevant RFC. Note: this does
// NOT validate the email address in any functional way. Just because
// it looks OK doesn't mean it works.

function validate_email(string $eaddr=""): boolean {
	if (empty($eaddr)) return false;
	$laddr = "";
	$laddr = $eaddr;

	// if the addr-spec is in a route-addr, strip away the phrase and <>s
	$laddr = preg_replace('/^.*</','', $laddr);
	$laddr = preg_replace('/>.*$/','',$laddr);
	if (preg_match('/^\@.*:/',$laddr)){ // path-relative domain
		list($domain,$addr_spec) = preg_split('/:/',$laddr);
		$domain = preg_replace('/^\@/','',$domain);
		if (!is_domain($domain)) return false;
		$laddr = $addr_spec;
	}
	return(is_addr_spec($laddr));
}

function is_addr_spec(string $eaddr=""): boolean {
	list($local_part,$domain) = preg_split('/\@/',$eaddr);
	if (!is_local_part($local_part) || !is_domain($domain)) return false;
	else return true;
}

function is_local_part(string $local_part=""): boolean {
	if (empty($local_part)) return false;

	$bit_array = preg_split('/\./',$local_part);
	while (list(,$bit) = each($bit_array)) {
		if (!is_word($bit)) return false;
	}
	return true;
}

function is_word(string $word=""): boolean {
	if (preg_match('/^".*"$/i',$word)) return(is_quoted_string($word));
	return(is_atom($word));
}

function is_quoted_string(string $word=""): boolean {
	$word = preg_replace('/^"/','',$word);	// remove leading quote
	$word = preg_replace('/"$/','',$word);	// remove trailing quote
	$word = preg_replace('/\\+/','',$word);	// remove any quoted-pairs
	if (preg_match('/\"\\\r/',$word))  	// if double_quote, \ or CR, its bad qtext
		return false;
	return true;
}

function is_atom(string $atom=""): boolean {
	if (
	(preg_match('/[\(\)\<\>\@\,\;\:\\\"\.\[\]]/',$atom))	// specials
		|| (preg_match('/\040/',$atom))			// SPACE
		|| (preg_match('/[\x00-\x1F]/',$atom))		// CTLs
	) {
		return false;
	}
	return true;
}

function is_domain(string $domain=""): boolean {
	if (empty($domain)) return false;

	// this is not strictly required, but is 99% likely sign of a bad domain
	if (!preg_match('/\./',$domain)) return false;

	$dbit_array = preg_split('/./',$domain);
	while (list(,$dbit) = each($dbit_array)) {
		if (!is_sub_domain($dbit)) return false;
	}
	return true;
}

function is_sub_domain(string $subd=""): boolean {
	if (preg_match('/^\[.*\]$/',$subd)) // domain-literal
		return(is_domain_literal($subd));
	return(is_atom($subd));
}

function is_domain_literal(string $dom=""): boolean {
	$dom = preg_replace('/\\+/','',$dom);	// remove quoted pairs
	if (preg_match('/[\[\]\\\r]/',$dom))	// bad dtext characters
		return false;
	return true;
}

// void print_validate_email ([string email address])

// This function prints out the result of calling the validate_email()
// function on a given email address.

function print_validate_email (string $eaddr=""): void {
	$result = validate_email($eaddr) ? "is valid" : "is not valid";
	print "<h4>email address (" . htmlspecialchars($eaddr) . ") $result</h4>\n";
}

//print_validate_email("insight@bedrijfsnet.nl");

?>
