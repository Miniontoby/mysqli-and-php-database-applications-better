<?php
include("header.php");
include("start_page.php");

print "<p>
Here at Bag'O'Stuff, we've got so much stuff we don't know what to do with it.
So buy some and help us clear out some space.
</p>";

print subtitle("What've We Got?");

// retrieve a list of categories from the database and display it as
// an unordered list. each item in the list will be the name of the
// category, displayed as a link to the display page.
$result = safe_query("select * from categories order by category_id");
while ($row = mysqli_fetch_object($result)) {
	$values[] = anchor_tag("display.php?category_id={$row->category_id}",$row->category);
}
print ul_list($values);

include("end_page.php");

?>
