<?php

require_once __DIR__.'/CsvReader.php';
require_once __DIR__.'/JsonFileWriter.php';

class ConvertUsersCsvToJsonModel
{
    
    private int $rowsWritten = 0;
    private int $rowsSkipped = 0;
    
    public function __construct(private \CsvReader $csv, private \JsonFileWriter $json)
    {
        
    }
    
    public function convert(): void
    {
        while (($row = $this->csv->fetchRow()) !== false) {
            if ($row === null) {
                $this->rowsSkipped++;
                continue;
            }
            
            if ($row->status == 1) {
                $statusName = 'ACTIVE';
            } elseif ($row->status == 2) {
                $statusName = 'INACTIVE';
            } else {
                $this->rowsSkipped++;
                continue;
            }
            
            $jsonRow = (object)[
                'ID' => $row->ID, 
                'full_name' => "{$row->First_name} {$row->Last_name}", 
                'email' => $row->email, 
                'password' => $row->password, //heslo ulozeno jako plaintext
                //'password' => password_hash($row->password, PASSWORD_DEFAULT), //heslo ulozeno jako hash
                'status' => $statusName
            ];
                
            $this->json->addRow($jsonRow);
            $this->rowsWritten++;
        }
        
        $this->csv->close();
        $this->json->close();
    }
    
    public function getRowsWritten(): int 
    {
        return $this->rowsWritten;
    }
    
    public function getRowsSkipped(): int
    {
        return $this->rowsSkipped;
    }
    
}
