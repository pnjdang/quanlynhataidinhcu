<?php

namespace app\modules\services;

use Yii;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ExportService
{
    /**
     * Streams dataset to native Excel (.xlsx) file using PhpSpreadsheet
     * 
     * @param \yii\db\ActiveQuery $query
     * @param array $columns List of columns from getExportColumns()
     * @param string $filename
     */
    public static function streamExportExcel($query, $columns, $filename = 'Export')
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        // Disable DB profiling & logging during export to prevent RAM memory accumulation
        if (Yii::$app->has('db')) {
            Yii::$app->db->enableProfiling = false;
            Yii::$app->db->enableLogging = false;
        }

        // Clean any output buffers
        if (ob_get_level()) {
            @ob_end_clean();
        }

        $cleanFilename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename) . '_' . date('Ymd_His');

        // Filter columns if user selected specific columns in export_cols
        $selectedCols = Yii::$app->request->get('export_cols');
        if (is_array($selectedCols) && !empty($selectedCols)) {
            $filteredColumns = [];
            foreach ($selectedCols as $colIdx) {
                if (isset($columns[(int)$colIdx])) {
                    $filteredColumns[] = $columns[(int)$colIdx];
                }
            }
            if (!empty($filteredColumns)) {
                $columns = $filteredColumns;
            }
        }

        // Build header labels and column extractors
        $headers = [];
        $columnExtractors = [];
        $sttCounter = 1;

        foreach ($columns as $idx => $col) {
            if (is_array($col) && isset($col['class']) && strpos($col['class'], 'SerialColumn') !== false) {
                $headers[] = 'STT';
                $columnExtractors[] = function($model) use (&$sttCounter) {
                    return $sttCounter++;
                };
                continue;
            }

            if (is_string($col)) {
                $headers[] = strtoupper($col);
                $columnExtractors[] = function($model) use ($col) {
                    return $model->$col ?? '';
                };
                continue;
            }

            if (is_array($col)) {
                $label = $col['label'] ?? ($col['attribute'] ?? "Cột " . ($idx + 1));
                $headers[] = $label;

                if (isset($col['value']) && is_callable($col['value'])) {
                    $columnExtractors[] = $col['value'];
                } elseif (isset($col['attribute'])) {
                    $attr = $col['attribute'];
                    $columnExtractors[] = function($model) use ($attr) {
                        return self::getNestedAttribute($model, $attr);
                    };
                } else {
                    $columnExtractors[] = function() { return ''; };
                }
            }
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Danh sách');
        $sheet->setShowGridLines(true);

        // Header Row
        $colCount = count($headers);
        for ($i = 0; $i < $colCount; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i + 1);
            $sheet->setCellValue($colLetter . '1', $headers[$i]);
        }

        $lastColLetter = Coordinate::stringFromColumnIndex($colCount > 0 ? $colCount : 1);

        // Header Style (Navy blue, bold white text, centered)
        $headerRange = 'A1:' . $lastColLetter . '1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D9D9D9'],
                ],
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Data Rows
        $rowIndex = 2;
        $colWidths = [];
        for ($i = 0; $i < $colCount; $i++) {
            $colWidths[$i + 1] = mb_strlen((string)$headers[$i], 'UTF-8');
        }

        foreach ($query->batch(500) as $models) {
            foreach ($models as $model) {
                $colIdx = 1;
                foreach ($columnExtractors as $extractor) {
                    $val = call_user_func($extractor, $model);
                    if (is_null($val)) {
                        $val = '';
                    } elseif (is_bool($val)) {
                        $val = $val ? 'Có' : 'Không';
                    }

                    $cellCoord = Coordinate::stringFromColumnIndex($colIdx) . $rowIndex;

                    if (is_int($val) || is_float($val)) {
                        $sheet->setCellValue($cellCoord, $val);
                        if ($rowIndex <= 200) {
                            $colWidths[$colIdx] = max($colWidths[$colIdx] ?? 0, strlen((string)$val));
                        }
                    } else {
                        $valStr = (string)$val;
                        // Preserve leading zeros for phone numbers / CCCD / codes
                        if (preg_match('/^0\d+$/', $valStr) || (strlen($valStr) >= 9 && ctype_digit($valStr))) {
                            $sheet->setCellValueExplicit($cellCoord, $valStr, DataType::TYPE_STRING);
                        } else {
                            $sheet->setCellValue($cellCoord, $valStr);
                        }
                        if ($rowIndex <= 200) {
                            $colWidths[$colIdx] = max($colWidths[$colIdx] ?? 0, mb_strlen($valStr, 'UTF-8'));
                        }
                    }
                    $colIdx++;
                }
                $sheet->getRowDimension($rowIndex)->setRowHeight(20);
                $rowIndex++;
            }
            unset($models);
            gc_collect_cycles();
        }

        $lastRowIndex = $rowIndex - 1;
        if ($lastRowIndex >= 2) {
            $dataRange = 'A2:' . $lastColLetter . $lastRowIndex;
            $sheet->getStyle($dataRange)->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'E0E0E0'],
                    ],
                ],
            ]);
        }

        // Fast column width calculation (avoids scanning 400,000+ cells font metrics)
        for ($i = 1; $i <= $colCount; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $w = min(max(($colWidths[$i] ?? 10) + 4, 12), 50);
            $sheet->getColumnDimension($colLetter)->setWidth($w);
        }

        // Set headers for file download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $cleanFilename . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit(0);
    }

    /**
     * Streams dataset to CSV with UTF-8 BOM (Legacy fallback)
     * 
     * @param \yii\db\ActiveQuery $query
     * @param array $columns List of columns from getExportColumns()
     * @param string $filename
     */
    public static function streamExportCsv($query, $columns, $filename = 'Export')
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        // Disable DB profiling & logging during export
        if (Yii::$app->has('db')) {
            Yii::$app->db->enableProfiling = false;
            Yii::$app->db->enableLogging = false;
        }

        // Clean any output buffers
        if (ob_get_level()) {
            @ob_end_clean();
        }

        $cleanFilename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename) . '_' . date('Ymd_His');

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $cleanFilename . '.csv"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $out = fopen('php://output', 'w');

        // Write UTF-8 BOM for Microsoft Excel auto-detect UTF-8
        fwrite($out, "\xEF\xBB\xBF");

        // Filter columns if user selected specific columns in export_cols
        $selectedCols = Yii::$app->request->get('export_cols');
        if (is_array($selectedCols) && !empty($selectedCols)) {
            $filteredColumns = [];
            foreach ($selectedCols as $colIdx) {
                if (isset($columns[(int)$colIdx])) {
                    $filteredColumns[] = $columns[(int)$colIdx];
                }
            }
            if (!empty($filteredColumns)) {
                $columns = $filteredColumns;
            }
        }

        // Build header labels and column extractors
        $headers = [];
        $columnExtractors = [];
        $sttCounter = 1;

        foreach ($columns as $idx => $col) {
            if (is_array($col) && isset($col['class']) && strpos($col['class'], 'SerialColumn') !== false) {
                $headers[] = 'STT';
                $columnExtractors[] = function($model) use (&$sttCounter) {
                    return $sttCounter++;
                };
                continue;
            }

            if (is_string($col)) {
                $headers[] = strtoupper($col);
                $columnExtractors[] = function($model) use ($col) {
                    return $model->$col ?? '';
                };
                continue;
            }

            if (is_array($col)) {
                $label = $col['label'] ?? ($col['attribute'] ?? "Cột " . ($idx + 1));
                $headers[] = $label;

                if (isset($col['value']) && is_callable($col['value'])) {
                    $columnExtractors[] = $col['value'];
                } elseif (isset($col['attribute'])) {
                    $attr = $col['attribute'];
                    $columnExtractors[] = function($model) use ($attr) {
                        return self::getNestedAttribute($model, $attr);
                    };
                } else {
                    $columnExtractors[] = function() { return ''; };
                }
            }
        }

        // Write Header Row
        fputcsv($out, $headers);

        // Stream Query Batching (500 records at a time)
        foreach ($query->batch(500) as $models) {
            foreach ($models as $model) {
                $row = [];
                foreach ($columnExtractors as $extractor) {
                    $val = call_user_func($extractor, $model);
                    if (is_bool($val)) {
                        $val = $val ? 'Có' : 'Không';
                    }
                    $row[] = (string)$val;
                }
                fputcsv($out, $row);
            }
            if (function_exists('flush')) {
                @flush();
            }
            unset($models);
            gc_collect_cycles();
        }

        fclose($out);
        exit(0);
    }

    private static function getNestedAttribute($model, $attribute)
    {
        if (strpos($attribute, '.') !== false) {
            $parts = explode('.', $attribute);
            $curr = $model;
            foreach ($parts as $part) {
                if (is_object($curr) && isset($curr->$part)) {
                    $curr = $curr->$part;
                } else {
                    return '';
                }
            }
            return is_scalar($curr) ? $curr : '';
        }
        return $model->$attribute ?? '';
    }
}

