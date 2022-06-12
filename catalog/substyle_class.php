<?php

class SubStyle extends Style {
	var $description;

	// Methods:

	// void SubStyle ([object parent [, array attributes]])
	// This is the constructor method for the SubStyle class.
	// It passes its arguments on to the Base class constructor
	// (defined in base_class.php).
	function SubStyle ($parent="",$atts="") {
		$this->Base($parent,$atts);
	}

	// boolean FetchSubStyle ([int substyle_id])
	// This method retrieves information about a substyle,
	// as defined by either the substyle_id argument or
	// the existing substyle_id property of the object, from
	// the MySQL substyles database table. If substyle_id
	// is not defined, the error property is set to an error
	// message and the method returns FALSE. Otherwise,
	// the information is retrieved and passed to the
	// Construct() method of the Base class to be set as
	// properties of the object.
	function FetchSubStyle ($substyle_id=0) {
		if (!empty($substyle_id)) $this->substyle_id = $substyle_id;
		if (empty($this->substyle_id)) {
			$this->error = "no substyle_id to fetch";
			return FALSE;
		}
		$result = safe_query("select * from substyles where substyle_id = $this->substyle_id");
		if (!$result) return FALSE;

		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// string PrintSubStyle ([int style_price [, string style_description [, string product_description]]])
	// This method returns a string containing information about the
	// object. If the object's price and/or description are not equal to
	// the equivalent values from the substyle's style and product,
	// as passed in as arguments to the method, they are included
	// in the description.
	function PrintSubStyle(int $style_price=0, string $style_dsc="", string $product_dsc="") {
		$output = $this->substyle;
		$extra = "";
		if ($this->price != $style_price) $extra .= $this->price;

		if (!empty($this->description) && $this->description != $style_dsc && $this->description != $product_dsc) {
			if (!empty($extra)) $extra .= " - ";
			$extra .= $this->description;
		}
		if (!empty($extra)) $extra = " ($extra)";
		$output .= $extra;
		return $output;
	}

	// int SaveSubStyle (void)
	// This method attempts to write the object to the substyles
	// database table.
	function SaveSubStyle () {
		if (empty($this->substyle_id)) {
			// if no substyle_id is defined, create a record
			// in the substyles table, get the ID for that
			// record (automatically assigned by MySQL),
			// and store it in the substyle_id property.
			safe_query("insert into substyles (category_id) values ($this->category_id)");
			$this->substyle_id = mysqli_insert_id($mylink);
		}

		// use the cleanup_text() function (defined in
		// /book/functions/basic.php) to format the substyl
		// description for entry into the database
		$cleandsc = cleanup_text($this->description);

		// get a version of the substyle price suitable
		// for use in an SQL update query
		$nullprice = $this->sql_format("price");

		return safe_query("update substyles set substyle = '$this->substyle', price = $nullprice, description = '$cleandsc' where substyle_id = $this->substyle_id");
	}

	// int SaveSubStyleMap (void)
	// This method will save a mapping of the substyle described
	// by the object to the style and product identified by the style_id
	// and product_id properties.
	function SaveSubStyleMap () {
		if (empty($this->product_id)) {
			$this->error = "no product_id defined for mapping";
			return FALSE;
		}
		if (empty($this->style_id)) {
			$this->error = "no style_id defined for mapping";
			return FALSE;
		}
		if (empty($this->substyle_id)) {
			// if no substyle_id is defined, call the SaveSubStyle() method to create a record
			// in the substyles table and set the substyle_id property.
			$this->SaveSubStyle();
		}

		// use the cleanup_text() function to format the substyle description for entry into the database
		$cleandsc = cleanup_text($this->description);

		// use the set_image_src() method of the Base class to set the image_src property. this will handle any image file uploads.
		$this->set_image_src("images/product_" . $this->product_id . "_style_" . $this->style_id . "_substyle_" . $this->substyle_id);

		// use the get_sql_format() method of the Base class to get versions of the price and image_src properties
		// suitable for use in an SQL update query.
		$nullprice = $this->sql_format("price");
		$nullimage_src = $this->sql_format("image_src");

		// attempt to create a mapping of this substyle to the given style and product and return the result
		return safe_query("insert into style_substyle_map (style_id, substyle_id, price, description, image_src) values ($this->style_id, $this->substyle_id,$nullprice, '$cleandsc', $nullimage_src)");
	}
}
?>
