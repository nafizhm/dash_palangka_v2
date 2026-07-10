<?php

namespace App\Support;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class GtWorkbookReader
{
    private array $sharedStrings = [];

    private SimpleXMLElement $worksheet;

    public function __construct(
        private readonly string $filePath,
        private readonly string $sheetName = 'GT',
    ) {
        $zip = new ZipArchive();

        if ($zip->open($this->filePath) !== true) {
            throw new RuntimeException('File Excel tidak bisa dibuka.');
        }

        $this->sharedStrings = $this->loadSharedStrings($zip);
        $worksheetPath = $this->resolveWorksheetPath($zip, $this->sheetName);
        $worksheetXml = $zip->getFromName($worksheetPath);

        $zip->close();

        if ($worksheetXml === false) {
            throw new RuntimeException("Sheet {$this->sheetName} tidak ditemukan di workbook.");
        }

        $worksheet = simplexml_load_string($worksheetXml);

        if (! $worksheet instanceof SimpleXMLElement) {
            throw new RuntimeException("Sheet {$this->sheetName} gagal diparsing.");
        }

        $worksheet->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $this->worksheet = $worksheet;
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $dateColumns
     * @return array<int, array{row_number:int, values:array<string, ?string>}>
     */
    public function getRows(array $columns, array $dateColumns = [], int $startRow = 4): array
    {
        $rows = $this->worksheet->xpath('//x:sheetData/x:row') ?: [];
        $payload = [];

        foreach ($rows as $row) {
            $rowNumber = (int) ($row['r'] ?? 0);

            if ($rowNumber < $startRow) {
                continue;
            }

            $cellMap = [];

            foreach ($row->c as $cell) {
                $reference = (string) ($cell['r'] ?? '');
                $column = preg_replace('/\d+/', '', $reference) ?? '';

                if (! in_array($column, $columns, true)) {
                    continue;
                }

                $cellMap[$column] = $this->extractCellValue($cell, in_array($column, $dateColumns, true));
            }

            $orderedValues = [];

            foreach ($columns as $column) {
                $orderedValues[$column] = $cellMap[$column] ?? null;
            }

            $payload[] = [
                'row_number' => $rowNumber,
                'values' => $orderedValues,
            ];
        }

        return $payload;
    }

    private function extractCellValue(SimpleXMLElement $cell, bool $isDateColumn): ?string
    {
        $type = (string) ($cell['t'] ?? '');

        if ($type === 's') {
            $index = (int) ($cell->v ?? 0);

            return $this->normalizeValue($this->sharedStrings[$index] ?? null);
        }

        if ($type === 'inlineStr') {
            $parts = [];

            if (isset($cell->is->t)) {
                $parts[] = (string) $cell->is->t;
            }

            if (isset($cell->is->r)) {
                foreach ($cell->is->r as $run) {
                    $parts[] = (string) $run->t;
                }
            }

            return $this->normalizeValue(implode('', $parts));
        }

        if (! isset($cell->v)) {
            return null;
        }

        $value = (string) $cell->v;

        if ($isDateColumn && is_numeric($value) && (float) $value > 30000) {
            return $this->formatExcelDate((float) $value);
        }

        return $this->normalizeValue($value);
    }

    /**
     * @return array<int, string>
     */
    private function loadSharedStrings(ZipArchive $zip): array
    {
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');

        if ($sharedStringsXml === false) {
            return [];
        }

        $sharedStrings = simplexml_load_string($sharedStringsXml);

        if (! $sharedStrings instanceof SimpleXMLElement) {
            return [];
        }

        $strings = [];

        foreach ($sharedStrings->si as $stringItem) {
            if (isset($stringItem->t)) {
                $strings[] = trim((string) $stringItem->t);
                continue;
            }

            if (isset($stringItem->r)) {
                $parts = [];

                foreach ($stringItem->r as $run) {
                    $parts[] = (string) $run->t;
                }

                $strings[] = trim(implode('', $parts));
                continue;
            }

            $strings[] = '';
        }

        return $strings;
    }

    private function resolveWorksheetPath(ZipArchive $zip, string $sheetName): string
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relationshipXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookXml === false || $relationshipXml === false) {
            throw new RuntimeException('Metadata workbook tidak lengkap.');
        }

        $workbook = simplexml_load_string($workbookXml);
        $relationships = simplexml_load_string($relationshipXml);

        if (! $workbook instanceof SimpleXMLElement || ! $relationships instanceof SimpleXMLElement) {
            throw new RuntimeException('Metadata workbook gagal diparsing.');
        }

        $workbook->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $workbook->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $sheetNodes = $workbook->xpath("//x:sheets/x:sheet[@name='{$sheetName}']") ?: [];

        if ($sheetNodes === []) {
            throw new RuntimeException("Sheet {$sheetName} tidak ditemukan.");
        }

        $relationId = (string) $sheetNodes[0]->attributes('r', true)->id;

        foreach ($relationships->Relationship as $relationship) {
            if ((string) $relationship['Id'] === $relationId) {
                return 'xl/'.ltrim((string) $relationship['Target'], '/');
            }
        }

        throw new RuntimeException("Relasi sheet {$sheetName} tidak ditemukan.");
    }

    private function formatExcelDate(float $serial): string
    {
        $base = new \DateTimeImmutable('1899-12-30');
        $date = $base->modify('+'.((int) floor($serial)).' days');

        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return sprintf(
            '%02d %s, %04d',
            (int) $date->format('d'),
            $months[(int) $date->format('n')],
            (int) $date->format('Y')
        );
    }

    private function normalizeValue(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $value));

        return $normalized === '' ? null : $normalized;
    }
}
