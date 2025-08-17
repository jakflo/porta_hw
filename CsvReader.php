<?php

/**
 * nacte csv soubor, ktery pak lze vypisovat po 1 radku
 * 1 radek csv je hlavicka s nazvy sloupcu, mezery budou zmeneny na podrzitka
 */
class CsvReader
{
    private $handle = null;
    private array $header = [];
    private int $rowsSkipped = 0;

    public function __construct(private string $filePath, private string $delimiter = ',')
    {
        $this->open();
    }
    
    public function __destruct()
    {
        $this->close();
    }
    
    /**
     * nacte a vrati 1 radek z Csv souboru
     * vrati StdClass s daty, nebo false, pokud uz se dojelo na konec souboru, 
     * nebo null, pokud nesedi pocet sloupcu na radku a v hlavicce
     * @return StdClass|false|null
     * @throws \Exception
     */
    public function fetchRow(): StdClass|false|null
    {
        $row = fgetcsv($this->handle, 0, $this->delimiter);

        if ($row === false) {
            return false;
        }

        if (count($row) !== count($this->header)) {
            $this->rowsSkipped++;
            return null;
        }

        return (object) array_combine($this->header, $row);
    }

    public function close(): void
    {
        if ($this->handle !== null) {
            fclose($this->handle);
            $this->handle = null;
        }
    }
    
    public function getRowsSkipped(): int
    {
        return $this->rowsSkipped;
    }
    
    private function open(): void
    {
        if (!file_exists($this->filePath) || !is_readable($this->filePath)) {
            throw new \Exception("File '{$this->filePath}' not found");
        }

        $this->handle = fopen($this->filePath, 'r');

        if ($this->handle === false) {
            throw new \Exception("Cant open '{$this->filePath}'");
        }

        $this->header = fgetcsv($this->handle, 0, $this->delimiter) ?: [];
        
        //mezery zmenime na podrtzitka
        foreach ($this->header as &$columnName) {
            $columnName = str_replace(' ', '_', $columnName);
        }
    }
    
}
