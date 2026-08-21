<?php
/**
 * PHPExcel
 *
 * Copyright (c) 2006 - 2010 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category	PHPExcel
 * @package		Cell
 * @copyright	Copyright (c) 2006 - 2010 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license		http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt	LGPL
 * @version		1.7.2, 2010-01-11
 */


/** PHPExcel root directory */
if (!defined('ROOT')) {
	/**
	 * @ignore
	 */
	define('ROOT', dirname(__FILE__) . '/../');
}

/** Cell_DataType */
require_once ROOT . 'PHPExcel/Cell/DataType.php';

/** Cell_DataValidation */
require_once ROOT . 'PHPExcel/Cell/DataValidation.php';

/** Cell_Hyperlink */
require_once ROOT . 'PHPExcel/Cell/Hyperlink.php';

/** Worksheet */
require_once ROOT . 'PHPExcel/Worksheet.php';

/** Calculation */
require_once ROOT . 'PHPExcel/Calculation.php';

/** Cell_IValueBinder */
require_once ROOT . 'PHPExcel/Cell/IValueBinder.php';

/** Cell_DefaultValueBinder */
require_once ROOT . 'PHPExcel/Cell/DefaultValueBinder.php';

/** Shared_String */
require_once ROOT . 'PHPExcel/Shared/String.php';


/**
 * Cell
 *
 * @category   PHPExcel
 * @package	Cell
 * @copyright  Copyright (c) 2006 - 2010 PHPExcel (http://www.codeplex.com/PHPExcel)
 */
class Cell
{
	/**
	 * Value binder to use
	 *
	 * @var Cell_IValueBinder
	 */
	private static $_valueBinder = null;

	/**
	 * Column of the cell
	 *
	 * @var string
	 */
	private $_column;

	/**
	 * Row of the cell
	 *
	 * @var int
	 */
	private $_row;

	/**
	 * Value of the cell
	 *
	 * @var mixed
	 */
	private $_value;

	/**
	 * Calculated value of the cell (used for caching)
	 *
	 * @var mixed
	 */
	private $_calculatedValue = null;

	/**
	 * Type of the cell data
	 *
	 * @var string
	 */
	private $_dataType;

	/**
	 * Parent worksheet
	 *
	 * @var Worksheet
	 */
	private $_parent;

	/**
	 * Index to cellXf
	 *
	 * @var int
	 */
	private $_xfIndex;

	/**
	 * Create a new Cell
	 *
	 * @param 	string 				$pColumn
	 * @param 	int 				$pRow
	 * @param 	mixed 				$pValue
	 * @param 	string 				$pDataType
	 * @param 	Worksheet	$pSheet
	 * @throws	Exception
	 */
	public function __construct($pColumn = 'A', $pRow = 1, $pValue = null, $pDataType = null, Worksheet $pSheet = null)
	{
		// Initialise cell coordinate
		$this->_column = strtoupper($pColumn);
		$this->_row = $pRow;

		// Initialise cell value
		$this->_value = $pValue;

		// Set worksheet
		$this->_parent = $pSheet;

		// Set datatype?
		if (!is_null($pDataType)) {
			$this->_dataType = $pDataType;
		} else {
			if (!self::getValueBinder()->bindValue($this, $pValue)) {
				throw new Exception("Value could not be bound to cell.");
			}
		}

		// set default index to cellXf
		$this->_xfIndex = 0;
	}

	/**
	 * Get cell coordinate column
	 *
	 * @return string
	 */
	public function getColumn()
	{
		return $this->_column;
	}

	/**
	 * Get cell coordinate row
	 *
	 * @return int
	 */
	public function getRow()
	{
		return $this->_row;
	}

	/**
	 * Get cell coordinate
	 *
	 * @return string
	 */
	public function getCoordinate()
	{
		return $this->_column . $this->_row;
	}

	/**
	 * Get cell value
	 *
	 * @return mixed
	 */
	public function getValue()
	{
		return $this->_value;
	}

	/**
	 * Set cell value
	 *
	 * This clears the cell formula.
	 *
	 * @param mixed 	$pValue					Value
	 * @return Cell
	 */
	public function setValue($pValue = null)
	{
		if (!self::getValueBinder()->bindValue($this, $pValue)) {
			throw new Exception("Value could not be bound to cell.");
		}
		return $this;
	}

	/**
	 * Set cell value (with explicit data type given)
	 *
	 * @param mixed 	$pValue			Value
	 * @param string	$pDataType		Explicit data type
	 * @return Cell
	 * @throws Exception
	 */
	public function setValueExplicit($pValue = null, $pDataType = Cell_DataType::TYPE_STRING)
	{
		// set the value according to data type
		switch ($pDataType) {
			case Cell_DataType::TYPE_STRING:
			case Cell_DataType::TYPE_NULL:
			case Cell_DataType::TYPE_INLINE:
				$this->_value = Cell_DataType::checkString($pValue);
				break;

			case Cell_DataType::TYPE_NUMERIC:
				$this->_value = (float)$pValue;
				break;

			case Cell_DataType::TYPE_FORMULA:
				$this->_value = (string)$pValue;
				break;

			case Cell_DataType::TYPE_BOOL:
				$this->_value = (bool)$pValue;
				break;

			case Cell_DataType::TYPE_ERROR:
				$this->_value = Cell_DataType::checkErrorCode($pValue);
				break;

			default:
				throw new Exception('Invalid datatype: ' . $pDataType);
				break;
		}

		// set the datatype
		$this->_dataType = $pDataType;
		return $this;
	}

	/**
	 * Get caluclated cell value
	 *
	 * @return mixed
	 */
	public function getCalculatedValue($resetLog=true)
	{
//		echo 'Cell '.$this->getCoordinate().' value is a '.$this->_dataType.' with a value of '.$this->getValue().'<br />';
		if (!is_null($this->_calculatedValue) && $this->_dataType == Cell_DataType::TYPE_FORMULA) {
			try {
//				echo 'Cell value for '.$this->getCoordinate().' is a formula: Calculating value<br />';
				$result = Calculation::getInstance()->calculateCellValue($this,$resetLog);
			} catch ( Exception $ex ) {
//				echo 'Calculation Exception: '.$ex->getMessage().'<br />';
				$result = '#N/A';
			}

			if ((is_string($result)) && ($result == '#Not Yet Implemented')) {
//				echo 'Returning fallback value of '.$this->_calculatedValue.' for cell '.$this->getCoordinate().'<br />';
				return $this->_calculatedValue; // Fallback if calculation engine does not support the formula.
			} else {
//				echo 'Returning calculated value of '.$result.' for cell '.$this->getCoordinate().'<br />';
				return $result;
			}
		}

		if (is_null($this->_value)) {
//			echo 'Cell '.$this->getCoordinate().' has no value, formula or otherwise<br />';
			return null;
		} else if ($this->_dataType != Cell_DataType::TYPE_FORMULA) {
//			echo 'Cell value for '.$this->getCoordinate().' is not a formula: Returning data value of '.$this->_value.'<br />';
			return $this->_value;
		} else {
//			echo 'Cell value is a formula: Calculating value<br />';
			return Calculation::getInstance()->calculateCellValue($this,$resetLog);
		}
	}

	/**
	 * Set calculated value (used for caching)
	 *
	 * @param mixed $pValue	Value
	 * @return Cell
	 */
	public function setCalculatedValue($pValue = null)
	{
		if (!is_null($pValue)) {
			$this->_calculatedValue = $pValue;
		}
		return $this;
	}

	/**
	 * Get old calculated value (cached)
	 *
	 * @return mixed
	 */
	public function getOldCalculatedValue()
	{
		return $this->_calculatedValue;
	}

	/**
	 * Get cell data type
	 *
	 * @return string
	 */
	public function getDataType()
	{
		return $this->_dataType;
	}

	/**
	 * Set cell data type
	 *
	 * @param string $pDataType
	 * @return Cell
	 */
	public function setDataType($pDataType = Cell_DataType::TYPE_STRING)
	{
		$this->_dataType = $pDataType;
		return $this;
	}

	/**
	 * Has Data validation?
	 *
	 * @return boolean
	 */
	public function hasDataValidation()
	{
		if (!isset($this->_parent)) {
			throw new Exception('Cannot check for data validation when cell is not bound to a worksheet');
		}

		return $this->_parent->dataValidationExists($this->getCoordinate());
	}

	/**
	 * Get Data validation
	 *
	 * @return Cell_DataValidation
	 */
	public function getDataValidation()
	{
		if (!isset($this->_parent)) {
			throw new Exception('Cannot get data validation for cell that is not bound to a worksheet');
		}

		$dataValidation = $this->_parent->getDataValidation($this->getCoordinate());
		return $dataValidation;
	}

	/**
	 * Set Data validation
	 *
	 * @param 	Cell_DataValidation	$pDataValidation
	 * @throws 	Exception
	 * @return Cell
	 */
	public function setDataValidation(Cell_DataValidation $pDataValidation = null)
	{
		if (!isset($this->_parent)) {
			throw new Exception('Cannot set data validation for cell that is not bound to a worksheet');
		}

		$this->_parent->setDataValidation($this->getCoordinate(), $pDataValidation);
    	return $this;
	}

    /**
     * Has Hyperlink
     *
     * @return boolean
     */
    public function hasHyperlink()
    {
		if (!isset($this->_parent)) {
			throw new Exception('Cannot check for hyperlink when cell is not bound to a worksheet');
		}

		return $this->_parent->hyperlinkExists($this->getCoordinate());
    }

    /**
     * Get Hyperlink
     *
     * @throws Exception
     * @return Cell_Hyperlink
     */
    public function getHyperlink()
    {
		if (!isset($this->_parent)) {
			throw new Exception('Cannot get hyperlink for cell that is not bound to a worksheet');
		}

		$hyperlink = $this->_parent->getHyperlink($this->getCoordinate());
		return $hyperlink;
    }

	/**
	 * Set Hyperlink
	 *
	 * @param 	Cell_Hyperlink	$pHyperlink
	 * @throws 	Exception
	 * @return Cell
	 */
	public function setHyperlink(Cell_Hyperlink $pHyperlink = null)
	{
		if (!isset($this->_parent)) {
			throw new Exception('Cannot set hyperlink for cell that is not bound to a worksheet');
		}

		$this->_parent->setHyperlink($this->getCoordinate(), $pHyperlink);
    	return $this;
    }

	/**
	 * Get parent
	 *
	 * @return Worksheet
	 */
	public function getParent() {
		return $this->_parent;
	}

	/**
	 * Re-bind parent
	 *
	 * @param Worksheet $parent
	 * @return Cell
	 */
	public function rebindParent(Worksheet $parent) {
		$this->_parent = $parent;
		return $this;
	}

	/**
	 * Is cell in a specific range?
	 *
	 * @param 	string 	$pRange		Cell range (e.g. A1:A1)
	 * @return 	boolean
	 */
	public function isInRange($pRange = 'A1:A1')
	{
		// Uppercase coordinate
		$pRange = strtoupper($pRange);

   		// Extract range
   		$rangeA 	= '';
   		$rangeB 	= '';
   		if (strpos($pRange, ':') === false) {
   			$rangeA = $pRange;
   			$rangeB = $pRange;
   		} else {
   			list($rangeA, $rangeB) = explode(':', $pRange);
   		}

   		// Calculate range outer borders
   		$rangeStart = Cell::coordinateFromString($rangeA);
   		$rangeEnd 	= Cell::coordinateFromString($rangeB);

   		// Translate column into index
   		$rangeStart[0]	= Cell::columnIndexFromString($rangeStart[0]) - 1;
   		$rangeEnd[0]	= Cell::columnIndexFromString($rangeEnd[0]) - 1;

   		// Translate properties
		$myColumn		= Cell::columnIndexFromString($this->getColumn()) - 1;
		$myRow			= $this->getRow();

		// Verify if cell is in range
		return (
				($rangeStart[0] <= $myColumn && $rangeEnd[0] >= $myColumn) &&
				($rangeStart[1] <= $myRow && $rangeEnd[1] >= $myRow)
		);
	}

	/**
	 * Coordinate from string
	 *
	 * @param 	string 	$pCoordinateString
	 * @return 	array 	Array containing column and row (indexes 0 and 1)
	 * @throws	Exception
	 */
	public static function coordinateFromString($pCoordinateString = 'A1')
	{
		if (strpos($pCoordinateString,':') !== false) {
			throw new Exception('Cell coordinate string can not be a range of cells.');

		} else if ($pCoordinateString == '') {
			throw new Exception('Cell coordinate can not be zero-length string.');

		} else if (preg_match("/([$]?[A-Z]+)([$]?\d+)/", $pCoordinateString, $matches)) {
			list(, $column, $row) = $matches;
			return array($column, $row);

		} else {
			throw new Exception('Invalid cell coordinate.');

		}
	}

	/**
	 * Make string coordinate absolute
	 *
	 * @param 	string 	$pCoordinateString
	 * @return 	string	Absolute coordinate
	 * @throws	Exception
	 */
	public static function absoluteCoordinate($pCoordinateString = 'A1')
	{
		if (strpos($pCoordinateString,':') === false && strpos($pCoordinateString,',') === false) {
			// Return value
			$returnValue = '';

			// Create absolute coordinate
			list($column, $row) = Cell::coordinateFromString($pCoordinateString);
			$returnValue = '$' . $column . '$' . $row;

			// Return
			return $returnValue;
		} else {
			throw new Exception("Coordinate string should not be a cell range.");
		}
	}

	/**
	 * Split range into coordinate strings
	 *
	 * @param 	string 	$pRange
	 * @return 	array	Array containg one or more arrays containing one or two coordinate strings
	 */
	public static function splitRange($pRange = 'A1:A1')
	{
		$exploded = explode(',', $pRange);
		for ($i = 0; $i < count($exploded); ++$i) {
			$exploded[$i] = explode(':', $exploded[$i]);
		}
		return $exploded;
	}

	/**
	 * Build range from coordinate strings
	 *
	 * @param 	array	$pRange	Array containg one or more arrays containing one or two coordinate strings
	 * @return  string	String representation of $pRange
	 * @throws	Exception
	 */
	public static function buildRange($pRange)
	{
		// Verify range
		if (!is_array($pRange) || count($pRange) == 0 || !is_array($pRange[0])) {
			throw new Exception('Range does not contain any information.');
		}

		// Build range
		$imploded = array();
		for ($i = 0; $i < count($pRange); ++$i) {
			$pRange[$i] = implode(':', $pRange[$i]);
		}
		$imploded = implode(',', $pRange);

		return $imploded;
	}

	/**
	 * Calculate range dimension
	 *
	 * @param 	string 	$pRange		Cell range (e.g. A1:A1)
	 * @return 	array	Range dimension (width, height)
	 */
	public static function rangeDimension($pRange = 'A1:A1')
	{
		// Uppercase coordinate
		$pRange = strtoupper($pRange);

   		// Extract range
   		$rangeA 	= '';
   		$rangeB 	= '';
   		if (strpos($pRange, ':') === false) {
   			$rangeA = $pRange;
   			$rangeB = $pRange;
   		} else {
   			list($rangeA, $rangeB) = explode(':', $pRange);
   		}

   		// Calculate range outer borders
   		$rangeStart = Cell::coordinateFromString($rangeA);
   		$rangeEnd 	= Cell::coordinateFromString($rangeB);

   		// Translate column into index
   		$rangeStart[0]	= Cell::columnIndexFromString($rangeStart[0]);
   		$rangeEnd[0]	= Cell::columnIndexFromString($rangeEnd[0]);

   		return array( ($rangeEnd[0] - $rangeStart[0] + 1), ($rangeEnd[1] - $rangeStart[1] + 1) );
	}

	/**
	 * Column index from string
	 *
	 * @param 	string $pString
	 * @return 	int Column index (base 1 !!!)
	 * @throws 	Exception
	 */
	public static function columnIndexFromString($pString = 'A')
	{
		// Convert to uppercase
		$pString = strtoupper($pString);

		$strLen = strlen($pString);
		// Convert column to integer
		if ($strLen == 1) {
			return (ord($pString{0}) - 64);
		} elseif ($strLen == 2) {
			return $result = ((1 + (ord($pString{0}) - 65)) * 26) + (ord($pString{1}) - 64);
		} elseif ($strLen == 3) {
			return ((1 + (ord($pString{0}) - 65)) * 676) + ((1 + (ord($pString{1}) - 65)) * 26) + (ord($pString{2}) - 64);
		} else {
			throw new Exception("Column string index can not be " . ($strLen != 0 ? "longer than 3 characters" : "empty") . ".");
		}
	}

	/**
	 * String from columnindex
	 *
	 * @param int $pColumnIndex Column index (base 0 !!!)
	 * @return string
	 */
	public static function stringFromColumnIndex($pColumnIndex = 0)
	{
		// Determine column string
		if ($pColumnIndex < 26) {
			return chr(65 + $pColumnIndex);
		}
	   	return Cell::stringFromColumnIndex((int)($pColumnIndex / 26) -1).chr(65 + $pColumnIndex%26) ;
	}

	/**
	 * Extract all cell references in range
	 *
	 * @param 	string 	$pRange		Range (e.g. A1 or A1:A10 or A1:A10 A100:A1000)
	 * @return 	array	Array containing single cell references
	 */
	public static function extractAllCellReferencesInRange($pRange = 'A1') {
		// Returnvalue
		$returnValue = array();

		// Explode spaces
		$aExplodeSpaces = explode(' ', str_replace('$', '', strtoupper($pRange)));
		foreach ($aExplodeSpaces as $explodedSpaces) {
			// Single cell?
			if (strpos($explodedSpaces,':') === false && strpos($explodedSpaces,',') === false) {
				$col = 'A';
				$row = 1;
				list($col, $row) = Cell::coordinateFromString($explodedSpaces);

				if (strlen($col) <= 2) {
					$returnValue[] = $explodedSpaces;
				}

				continue;
			}

			// Range...
			$range = Cell::splitRange($explodedSpaces);
			for ($i = 0; $i < count($range); ++$i) {
				// Single cell?
				if (count($range[$i]) == 1) {
					$col = 'A';
					$row = 1;
					list($col, $row) = Cell::coordinateFromString($range[$i]);

					if (strlen($col) <= 2) {
						$returnValue[] = $explodedSpaces;
					}
				}

				// Range...
				$rangeStart		= $rangeEnd		= '';
				$startingCol	= $startingRow	= $endingCol	= $endingRow	= 0;

				list($rangeStart, $rangeEnd) 		= $range[$i];
				list($startingCol, $startingRow)	= Cell::coordinateFromString($rangeStart);
				list($endingCol, $endingRow) 	 	= Cell::coordinateFromString($rangeEnd);

				// Conversions...
				$startingCol 	= Cell::columnIndexFromString($startingCol);
				$endingCol 		= Cell::columnIndexFromString($endingCol);

				// Current data
				$currentCol 	= --$startingCol;
				$currentRow 	= $startingRow;

				// Loop cells
				while ($currentCol < $endingCol) {
					$loopColumn = Cell::stringFromColumnIndex($currentCol);
					while ($currentRow <= $endingRow) {
						$returnValue[] = $loopColumn.$currentRow;
						++$currentRow;
					}
					++$currentCol;
					$currentRow = $startingRow;
				}
			}
		}

		// Return value
		return $returnValue;
	}

	/**
	 * Compare 2 cells
	 *
	 * @param 	Cell	$a	Cell a
	 * @param 	Cell	$a	Cell b
	 * @return 	int		Result of comparison (always -1 or 1, never zero!)
	 */
	public static function compareCells(Cell $a, Cell $b)
	{
		if ($a->_row < $b->_row) {
			return -1;
		} elseif ($a->_row > $b->_row) {
			return 1;
		} elseif (Cell::columnIndexFromString($a->_column) < Cell::columnIndexFromString($b->_column)) {
			return -1;
		} else {
			return 1;
		}
	}

	/**
	 * Get value binder to use
	 *
	 * @return Cell_IValueBinder
	 */
	public static function getValueBinder() {
		if (is_null(self::$_valueBinder)) {
			self::$_valueBinder = new Cell_DefaultValueBinder();
		}

		return self::$_valueBinder;
	}

	/**
	 * Set value binder to use
	 *
	 * @param Cell_IValueBinder $binder
	 * @throws Exception
	 */
	public static function setValueBinder(Cell_IValueBinder $binder = null) {
		if (is_null($binder)) {
			throw new Exception("A Cell_IValueBinder is required for PHPExcel to function correctly.");
		}

		self::$_valueBinder = $binder;
	}

	/**
	 * Implement PHP __clone to create a deep clone, not just a shallow copy.
	 */
	public function __clone() {
		$vars = get_object_vars($this);
		foreach ($vars as $key => $value) {
			if (is_object($value)) {
				$this->$key = clone $value;
			} else {
				$this->$key = $value;
			}
		}
	}

	/**
	 * Get index to cellXf
	 *
	 * @return int
	 */
	public function getXfIndex()
	{
		return $this->_xfIndex;
	}

	/**
	 * Set index to cellXf
	 *
	 * @param int $pValue
	 * @return Cell
	 */
	public function setXfIndex($pValue = 0)
	{
		$this->_xfIndex = $pValue;
		return $this;
	}

}
