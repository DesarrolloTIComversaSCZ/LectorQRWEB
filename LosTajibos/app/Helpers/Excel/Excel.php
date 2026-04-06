<?php

namespace App\Helpers\Excel;

use PhpOffice\PhpSpreadsheet\IOFactory;

class Excel
{
    public static function getLikeJSON($path)
    {
        $filePath = storage_path($path);
        if (!file_exists($filePath)) {
            return ['error' => 'File not found'];
        }

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        $excelData = [];
        $headers = [];
        foreach ($sheet->getRowIterator() as $index => $row) {
            $rowData = [];
            foreach ($row->getCellIterator() as $cell) {
                $rowData[] = $cell->getValue();
            }
            if ($index === 1) {
                $headers = $rowData;
                continue;
            }
            $excelData[] = array_combine($headers, $rowData);
        }

        return $excelData;
    }
}