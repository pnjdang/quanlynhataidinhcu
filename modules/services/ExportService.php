<?php

namespace app\modules\services;

use Yii;

class ExportService
{
    /**
     * Streams dataset to CSV with UTF-8 BOM for instant Excel opening without memory overhead
     * 
     * @param \yii\db\ActiveQuery $query
     * @param array $columns List of columns from getExportColumns()
     * @param string $filename
     */
    public static function streamExportCsv($query, $columns, $filename = 'Export')
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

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
