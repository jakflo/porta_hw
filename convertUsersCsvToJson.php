<?php

ini_set('max_execution_time', 0);

require_once __DIR__.'/CsvReader.php';
require_once __DIR__.'/JsonFileWriter.php';
require_once __DIR__.'/ConvertUsersCsvToJsonModel.php';

$inputCsvFilePath = __DIR__.'/data_ukol.csv';
$outputJsonFilePath = __DIR__.'/output.json';

$inputCsv = new \CsvReader($inputCsvFilePath);
$outputJson = new \JsonFileWriter($outputJsonFilePath);
$model = new \ConvertUsersCsvToJsonModel($inputCsv, $outputJson);
$model->convert();

echo "Job completed, {$model->getRowsWritten()} rows written". PHP_EOL;
if ($model->getRowsSkipped() > 0) {
    echo "{$model->getRowsSkipped()} rows skipped". PHP_EOL;
}
