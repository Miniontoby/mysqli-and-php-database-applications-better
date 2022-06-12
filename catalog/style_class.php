<?php

class Style extends Product {
	// Properties:

	// int substyle_count
	// int substyle_price_count
	// array substyles
	// These properties relate to the substyles mapped to this style.
	// In particular, the substyles property, if used, will be an
	// array of SubStyle class objects.
	var	$substyle_count;
	var	$substyle_price_count;
	var	$substyles;
	var 	$error;


	// Methods:


	// void Style ([object parent [, array attributes]])
	// This is the constructor method for the Style class.
	// It assigns an empty array to the substyles property,
	// and passes its arguments to the Base class constructor
	// (defined in base.php) to set other properties for the object.
	function Style ($parent="",$atts="") {
		$this->substyles = array();
		$this->Base($parent,$atts);
	}

	// boolean FetchStyle ([int style_id])
	// This method will retrieve information about a style,
	// identified either by the style_id argument or
	// the style_id property of the object, from the MySQL
	// styles table. If no style_id is defined, the error
	// property is set to an error message and the method
	// returns FALSE. Otherwise, the information is retrieved
	// and passed to the Construct() method of the Base class
	// to be set as properties of the object.
	function FetchStyle($style_id=0) {
		if (!empty($style_id)) $this->style_id = $style_id;
		if (empty($this->style_id)) {
			$this->error = "no style_id to fetch";
			return FALSE;
		}
		$result = safe_query("select * from styles where style_id = $this->style_id");
		if (!$result) return FALSE;

		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// void LoadStyle ([int style_id])
	// This method calls the FetchStyle() method to retrieve
	// information about a style from the database. It then
	// gets any substyles mapped to the style and stores
	// them as SubStyle objects in the substyles array property,
	// by way of the AddSubStyle() method. The substyle_count
	// property is set to the count of entries in the substyles
	// array.
	function LoadStyle($style_id=0) {
		$this->FetchStyle($style_id);
		$query = "select s.substyle_id,s.substyle,m.description,m.price from substyles s, style_substyle_map m where m.style_id = $this->style_id and m.substyle_id = s.substyle_id";
		$result = safe_query($query);
		while ($row = mysqli_fetch_array($result,MYSQLI_ASSOC)) $this->AddSubStyle($this,$row);

		$this->substyle_count = count($this->substyles);
	}

	// void AddSubStyle ([object parent [, array attributes]])
	// This method creates a SubStyle class object based on
	// the argument passed in, and stores it as a new entry
	// in the substyles array property. It exists primarily
	// to be overwritten in an extension to this class (see
	// the Shopping Cart application).
	function AddSubStyle(object $parent, array $atts = []) {
		$m = new SubStyle($parent,$atts);
		$this->substyles[] = $m;
	}

	// void SaveStyle (void)
	// This function writes the object information to the database.
	// It updates the styles table, as well as deleting and recreating
	// the mapping of this style to any substyles.
	function SaveStyle () {
		if (empty($this->style_id)) {
			// if the style_id property is empty, create
			// a record in the styles table, get the ID value
			// for that record (automatically assigned by MySQL),
			// and store it in style_id
			$result = safe_query("insert into styles (product_id, style) values ($this->product_id, '$this->style')");
			$this->style_id = mysqli_insert_id($mylink);
		}

		// use the cleanup_text() function (defined in
		// /book/functions/basic.php) on the style's description
		$cleandsc = cleanup_text($this->description);

		// set the image_src property using the set_image_src()
		// method of the Base class. this will handle any file
		// uploads.
		$this->set_image_src("images/product_" . $this->product_id . "_style_" . $this->style_id);

		// get versions of the price and image_src properties
		// suitable for use in an SQL update statement, by using
		//  the sql_format() method of the Base class
		$nullprice = $this->sql_format("price");
		$nullimage_src = $this->sql_format("image_src");

		// write the object information to the styles table
		$query = "update styles set style = '$this->style', description = '$cleandsc', price = $nullprice, image_src = $nullimage_src where style_id = $this->style_id";
		safe_query($query);

		// delete all existing mappings of this style to
		// substyles
		safe_query("delete from style_substyle_map where style_id = $this->style_id");

		reset($this->substyles);
		while (list($i,) = each($this->substyles)) {
			$t = &$this->substyles[$i];
			$t->style_id = $this->style_id;
			$t->product_id = $this->product_id;
			// call the SaveSubStyleMap() method of the
			// SubStyle class to write the mapping of
			// the substyle to this style out to the database
			$t->SaveSubStyleMap();
		}

		// check to see if there any substyles for this category
		// that are no longer mapped to any styles.
		$result = safe_query("select s.substyle_id, s.substyle, m.style_id from substyles s left join style_substyle_map m on s.substyle_id = m.substyle_id where s.category_id = $this->category_id having m.style_id is null");
		if ($result) {
			// delete unmapped substyles for this category
			while ($row = mysqli_fetch_object($result))
				safe_query("delete from substyles where substyle_id = $row->substyle_id");
		}
	}

	// int DeleteStyle (void)
	// This method will attempt to delete the style described by the
	// object from the styles table, as well as any mappings of
	// substyles to the style.
	function DeleteStyle () {
		if (empty($this->style_id)) {
			$this->error = "no style_id to delete";
			return FALSE;
		}
		safe_query("delete from style_substyle_map where style_id = $this->style_id");
		return safe_query("delete from styles where style_id = $this->style_id");
	}

	// void PrintStyleRow ([int product_price [, string product_description]])
	// This method prints out information about this style
	// as an HTML table row. If the style's price or description
	// match those passed in as arguments to this method, they
	// will not be displayed.
	function PrintStyleRow(int $product_price=0, string $product_dsc="") {
		print " <tr>\n";
		print table_cell($this->style);
		$price_cell = "";
		$price = $product_price;
		if ($this->price != $product_price) {
			$price = $this->price;
			$price_cell = $price;
		}
		print table_cell($price_cell);
		$dsc_cell = "";
		if (!empty($this->image_src)) {
			// if an image has been uploaded for this style,
			// print out the thumbnail version as a link
			// to the full-size image.
			$dsc_cell = anchor_tag($this->image_src,
				image_tag($this->thumb_src
					, array("align"=>"left")
				)
			);
		}
		if ($this->description != $product_dsc) $dsc_cell .= $this->description;
		if ($this->substyle_count > 0) {
			// if any substyles have been mapped to this style,
			// print them out as a comma-separated list
			$dsc_cell .= " <b>Available in:</b> ";
			reset($this->substyles);
			$comma = "";
			while (list($i,$m) = each($this->substyles)) {
				//$m = $this->substyles[$i];
				if ($m->description == $this->description || $m->description == $product_dsc) $m->description = "";
				$dsc_cell .= $comma;
				$dsc_cell .= $m->PrintSubStyle($price
					, $this->description
					, $product_dsc
				);
				$comma = ", ";
			}
		}
		print table_cell($dsc_cell);
		print "</tr>\n";
	}
}
?>
