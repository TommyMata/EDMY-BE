<?php
	function hasContent($content){
		return (isset($content) and trim($content) != '' and !is_null($content));
	}

	function booleanVal($val) {
		$results = false;
		
		if (
			$val === true or 
			$val === 1 or
			$val === '1' or
			strtolower($val) == 'true' or
			strtolower($val) == 'on' or
			strtolower($val) == 'yes' or
			strtolower($val) == 'y'
		) {
			$results = true;
		}
		return $results;
	}