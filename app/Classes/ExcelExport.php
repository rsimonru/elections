<?php

namespace App\Classes;
use XLSXWriter;

class ExcelExport
{
    private $headerStyles = [
        'font' => 'Arial', 'font-size' => 10, 'font-style' => 'bold', 'wrap_text' => true, 'color' => '#ffffff',
        'fill' => '#5c9bd1', 'halign' => 'center', 'border' => 'left,right,top,bottom', 'border-style' => 'thin', 'border-color' => '#ffffff'
    ];
    private $cellsStyles = ['font' => 'Arial', 'font-size' => 10, 'border' => 'left,right,top,bottom', 'border-style' => 'thin', 'border-color' => '#cccccc'];
    private $recordsInPage = 1000;
    public $filters = [];
    public $sort = [];
    public $extra_fields = [];
    public $defaultWidth = 11.5;
    public $query = null;
    public $fileName = null;
    public $jobLimit = 500;

    public function __construct(array $filters, array $sort = [], array $extra_fields = [])
    {
        $this->filters = $filters;
        $this->sort = $sort;
        $this->extra_fields = $extra_fields;
    }
    public function headings(): array
    {
        return [];
    }
    public function map($record): array
    {
        return [];
    }
    public function setQuery()
    {
        return null;
    }
    public function download()
    {
        $this->setQuery();
        if (!empty($this->query)) {
            $this->fileName = ($this->fileName) ? $this->fileName : $this->query->getModel()->getTable() . '.xlsx';
            $excel = new XLSXWriter();
            $headers = $this->headings();
            $excel->writeSheetHeader('Datos', array_column($headers, 'type', 'title'), $this->headerStyles + ['widths' => array_column($headers, 'width')]);

            $this->query->chunk($this->recordsInPage, function ($records) use ($excel) {
                foreach ($records as $record) {
                    $excel->writeSheetRow('Datos', $this->map($record), $this->cellsStyles);
                }
            });
            return response()->streamDownload(
                fn () => print($excel->writeToString()),
                $this->fileName,
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
            );
        } else {
            return false;
        }
    }
}
