<form action="https://secure.authorize.net/gateway/transact.dll">
<input type="hidden" name="x_ADC_URL" value="FALSE">
<input type="hidden" name="x_ADC_Delim_Data" value="TRUE">
<input type="hidden" name="x_login" value="testdrive">
<input type="hidden" name="x_version" value="3.0">
<input type="hidden" name="x_amount" value="1.00">
<input type="hidden" name="x_Card_Num" value="">
<input type="hidden" name="x_Exp_Date" value="05/2001">
<input type="submit" value="Click Here to Continue">
</form>
<?php

$fp = fopen("http://www.emindhealth.com/","r");
while ($fp && !feof($fp)) {
	print fgets($fp,2048);
}
fclose($fp);
?>
