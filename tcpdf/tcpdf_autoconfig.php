<?php
//============================================================+
// File name   : tcpdf_autoconfig.php
// Begin       : 2004-12-30
// Last Update : 2014-12-10
//
// Description : Configuration file for TCPDF.
//               (This file was automatically created)
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Defines constants for TCPDF.
 * @package com.tecnick.tcpdf
 * @copyright Copyright © 2004-2010 Nicola Asuni - Tecnick.com LTD - www.tecnick.com - info@tecnick.com
 */

// If you define the constant K_TCPDF_EXTERNAL_CONFIG, the following settings will be ignored.
if (!defined('K_TCPDF_EXTERNAL_CONFIG')) {

	// DOCUMENT_ROOT fix for IIS Webserver
	if ((!isset($_SERVER['DOCUMENT_ROOT'])) OR (empty($_SERVER['DOCUMENT_ROOT']))) {
		$_SERVER['DOCUMENT_ROOT'] = str_replace('\\', '/', dirname(__FILE__));
	};

	// Automatic calculation for the URL path
	if (isset($_SERVER['HTTP_HOST']) AND (!empty($_SERVER['HTTP_HOST']))) {
		$k_path_url = 'http://'.$_SERVER['HTTP_HOST'];
	} else {
		$k_path_url = 'http://localhost';
	}
	$k_path_url .= str_replace('\\', '/', substr($_SERVER['PHP_SELF'], 0, strrpos($_SERVER['PHP_SELF'], '/')));
	// Define the URL path to the TCPDF folder
	define ('K_PATH_URL', $k_path_url);

	// Path for PDF fonts
	define ('K_PATH_FONTS', K_PATH_MAIN.'fonts/');

	// Default font is dejavusans
	define ('PDF_FONT_NAME_MAIN', 'dejavusans');

	// Default font is helvetica
	define ('PDF_FONT_NAME_DATA', 'helvetica');

	// Default font size is 9 pt
	define ('PDF_FONT_SIZE_MAIN', 9);

	// Default font size is 6 pt
	define ('PDF_FONT_SIZE_DATA', 6);

	// Default margin is 1 cm
	define ('PDF_MARGIN_TOP', 27);
	define ('PDF_MARGIN_BOTTOM', 27);
	define ('PDF_MARGIN_LEFT', 15);
	define ('PDF_MARGIN_RIGHT', 15);

	// Default page format is A4
	define ('PDF_PAGE_FORMAT', 'A4');

	// Default page orientation is Portrait
	define ('PDF_PAGE_ORIENTATION', 'P');

	// Define the page format by size: A4 = 595.28 x 841.89 points
	define ('PDF_PAGE_SCALE', 72);

	// Define the default unit used for all values
	define ('PDF_UNIT', 'pt');

	// Set to true to enable the special procedure used on IE 6/7 to avoid large memory leak
	define ('K_SMALL_RATIO', 2);

	// Set to true to enable the special procedure used on IE 6/7 to avoid large memory leak
	define ('K_USE_MPDF', false);

	// Set to true to enable the special procedure used on IE 6/7 to avoid large memory leak
	define ('K_CELL_HEIGHT_RATIO', 1.25);

	// Set to true to enable the special procedure used on IE 6/7 to avoid large memory leak
	define ('K_TITLE_MAGNIFICATION', 1.3);

	// Set to true to enable the special procedure used on IE 6/7 to avoid large memory leak
	define ('K_TCPDF_THROW_EXCEPTION_ERROR', false);

}

//============================================================+
// END OF FILE
//============================================================+
