<?php

/**
 * zapisuje Stdclass objekty do json souboru, jako pole objektu
 * pocita se s velkymi objemy dat, proto to kazdych $flushEvery cyklu vysype pamet do souboru
 * Pozor! Existujici soubor bude prepsan
 */
class JsonFileWriter
{

    private $out;
    private bool $firstRow = true;
    private int $counter = 0;
    private bool $fileOpened = false;

    public function __construct(private string $filePath, private int $flushEvery = 1000)
    {
        $this->out = fopen($this->filePath, 'w');
        if (!$this->out) {
            throw new \RuntimeException("Cant open file: {$this->filePath}");
        }
        
        $this->fileOpened = true;
        fwrite($this->out, "[");
    }

    public function __destruct()
    {
        $this->close();
    }

    public function addRow(\StdClass $row): void
    {
        if (!$this->firstRow) {
            fwrite($this->out, ",");
        }
        else {
            $this->firstRow = false;
        }

        fwrite($this->out, json_encode($row, JSON_UNESCAPED_UNICODE));
        $this->counter++;

        if ($this->counter >= $this->flushEvery) {
            fflush($this->out);
            $this->counter = 0;
        }
    }

    public function close(): void
    {
        if ($this->fileOpened) {
            fwrite($this->out, "]");
            fflush($this->out);
            fclose($this->out);
            $this->fileOpened = false;
        }
    }
    
}
