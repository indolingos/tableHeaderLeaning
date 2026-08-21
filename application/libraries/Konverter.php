<?php

use phpDocumentor\Reflection\DocBlock\Tags\Var_;

  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Konverter {

	public static function buildSequence()
	{
		$seq = [];
		/** sequence 0 - 9  | chr(48) - chr(57) */
		for ($i = 48; $i <= 57; $i++) {
			array_push($seq, chr($i));
		}

		/** sequence a - z | chr(97) - chr(122) */
		for ($i = 97; $i <= 122; $i++) {
			array_push($seq, chr($i));
		}

		/** sequence A - Z | chr(65) - chr(90) */
		for ($i = 65; $i <= 90; $i++) {
			array_push($seq, chr($i));
		}

		return $seq;
	}

	public static function konvertIdBarcode($number=0, $seq=[])
	{
		$char_sequence = '';

		if ($number == 0) {
			return 1;
		}

		if (empty($seq)) {
			$seq = self::buildSequence();
		}

		// var_dump($seq);

		$max_sequence = 62; // count($seq);

		if ($number > 61) {
			$times = floor($number / 62);
			$char_sequence .= self::konvertIdBarcode($times, $seq);
		}

		$n = $number % $max_sequence;

		$char_sequence .= $seq[$n];

		return $char_sequence;
	}

	public static function revertSequence($code, $seq=[])
	{
		// static max sequence = 62
		$n = 0;

		if (strlen($code) == 1) {
			$n = array_search($code, $seq);
			return $n ;
		}

		$letters = str_split(strrev($code));

		foreach ($letters as $letter) {

			$factor = array_search($letter, $letters);
			if ($factor == 0) {
				$factor = 1;
			}
			
			$index_sequence = array_search($letter, $seq);

			if ($index_sequence == 0) {
				return $n +1;
			}			

			$n += ($index_sequence +1) * ($factor +1) * 61;

			return $n;

			// echo '<pre>'; 
			// var_dump($n, "$index_sequence * $factor * 62");			
			// echo '</pre>';			
		}


		return $n;
	}

	public static function revertIdBarcode($char_sequence, $seq=[])
	{
		if (empty($seq)) {
			$seq = self::buildSequence();
		}
	
		$max_sequence = 62;
	
		$number = 0;
	
		$char_array = str_split($char_sequence);
	
		foreach ($char_array as $char) {
			$n = array_search($char, $seq);
			$number = $number * $max_sequence + $n;
		}
	
		return $number;
	}

}

?>
