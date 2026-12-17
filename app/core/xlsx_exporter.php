<?php

class XlsxExporter
{
	private static function colLetter($index)
	{
		$letter = '';
		while ($index >= 0) {
			$letter = chr(65 + ($index % 26)) . $letter;
			$index = intdiv($index, 26) - 1;
		}
		return $letter;
	}

	private static function xmlEscape($value)
	{
		return htmlspecialchars((string)$value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
	}

	public static function download($filename, array $headers, array $rows, $sheetTitle = 'Отчёт')
	{
		$tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
		$zip = new ZipArchive();
		if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
			throw new RuntimeException('Не удалось создать XLSX-архив.');
		}

		$contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
			. '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
			. '<Default Extension="xml" ContentType="application/xml"/>'
			. '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
			. '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
			. '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
			. '</Types>';

		$rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
			. '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
			. '</Relationships>';

		$workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
			. '<sheets><sheet name="' . self::xmlEscape(mb_substr($sheetTitle, 0, 31)) . '" sheetId="1" r:id="rId1"/></sheets>'
			. '</workbook>';

		$workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
			. '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
			. '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
			. '</Relationships>';

		$styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
			. '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
			. '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE9ECEF"/></patternFill></fill></fills>'
			. '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
			. '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
			. '<cellXfs count="2">'
			. '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
			. '<xf numFmtId="0" fontId="1" fillId="1" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
			. '</cellXfs>'
			. '</styleSheet>';

		$sheetRows = '<row r="1">';
		foreach (array_values($headers) as $cIdx => $header) {
			$ref = self::colLetter($cIdx) . '1';
			$sheetRows .= '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . self::xmlEscape($header) . '</t></is></c>';
		}
		$sheetRows .= '</row>';

		$rowNum = 2;
		foreach ($rows as $row) {
			$sheetRows .= '<row r="' . $rowNum . '">';
			foreach (array_values($row) as $cIdx => $val) {
				$ref = self::colLetter($cIdx) . $rowNum;
				if (is_int($val) || is_float($val) || (is_string($val) && is_numeric($val) && !preg_match('/^0\d+/', $val))) {
					$sheetRows .= '<c r="' . $ref . '" s="0"><v>' . (0 + $val) . '</v></c>';
				} else {
					$sheetRows .= '<c r="' . $ref . '" t="inlineStr" s="0"><is><t>' . self::xmlEscape($val ?? '') . '</t></is></c>';
				}
			}
			$sheetRows .= '</row>';
			$rowNum++;
		}

		$sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
			. '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
			. '<sheetData>' . $sheetRows . '</sheetData>'
			. '</worksheet>';

		$zip->addFromString('[Content_Types].xml', $contentTypes);
		$zip->addFromString('_rels/.rels', $rels);
		$zip->addFromString('xl/workbook.xml', $workbook);
		$zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
		$zip->addFromString('xl/styles.xml', $styles);
		$zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
		$zip->close();

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . filesize($tmpFile));
		header('Cache-Control: max-age=0');
		readfile($tmpFile);
		@unlink($tmpFile);
		exit;
	}
}
