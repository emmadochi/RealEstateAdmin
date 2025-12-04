<?php
/**
 * CSV Processor Utility Class
 * 
 * Handles CSV file parsing and validation
 * Reusable for any CSV import functionality
 */

namespace App\Utilities;

use Exception;

class CSVProcessor
{
    /**
     * Parse CSV file
     * 
     * @param string $filePath
     * @param bool $hasHeaders
     * @return array Array of rows
     * @throws Exception
     */
    public function parse(string $filePath, bool $hasHeaders = true): array
    {
        if (!file_exists($filePath)) {
            throw new Exception("CSV file not found: {$filePath}");
        }

        $rows = [];
        $handle = fopen($filePath, 'r');
        
        if ($handle === false) {
            throw new Exception("Could not open CSV file: {$filePath}");
        }

        $headers = null;
        if ($hasHeaders) {
            $headers = fgetcsv($handle);
            if ($headers === false) {
                fclose($handle);
                throw new Exception("Could not read CSV headers");
            }
            // Clean headers
            $headers = array_map('trim', $headers);
        }

        while (($data = fgetcsv($handle)) !== false) {
            if ($hasHeaders && $headers) {
                // Combine headers with data
                $row = [];
                foreach ($headers as $index => $header) {
                    $row[$header] = $data[$index] ?? '';
                }
                $rows[] = $row;
            } else {
                $rows[] = $data;
            }
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Validate CSV structure
     * 
     * @param array $rows
     * @param array $requiredColumns
     * @return array Array of validation errors
     */
    public function validateStructure(array $rows, array $requiredColumns): array
    {
        $errors = [];

        if (empty($rows)) {
            $errors[] = "CSV file is empty";
            return $errors;
        }

        // Check if first row has all required columns
        $firstRow = $rows[0];
        if (is_array($firstRow)) {
            $rowKeys = array_keys($firstRow);
            foreach ($requiredColumns as $column) {
                if (!in_array($column, $rowKeys)) {
                    $errors[] = "Missing required column: {$column}";
                }
            }
        }

        return $errors;
    }

    /**
     * Validate CSV data
     * 
     * @param array $rows
     * @param array $rules Rules for each column (e.g., ['email' => 'email', 'phone' => 'required'])
     * @return array Array of validation errors
     */
    public function validateData(array $rows, array $rules): array
    {
        $errors = [];
        $validator = new \App\Utilities\Validator();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +2 because row 1 is headers, row 2 is first data row
            
            foreach ($rules as $column => $ruleString) {
                $value = $row[$column] ?? null;
                
                if (!$validator->validate([$column => $value], [$column => $ruleString])) {
                    $fieldErrors = $validator->getFieldErrors($column);
                    foreach ($fieldErrors as $error) {
                        $errors[] = "Row {$rowNumber}, Column '{$column}': {$error}";
                    }
                }
            }
        }

        return $errors;
    }

    /**
     * Clean CSV data
     * 
     * @param array $rows
     * @return array Cleaned rows
     */
    public function clean(array $rows): array
    {
        $cleaned = [];
        
        foreach ($rows as $row) {
            $cleanedRow = [];
            foreach ($row as $key => $value) {
                $cleanedRow[$key] = trim($value);
            }
            // Remove empty rows
            if (!empty(array_filter($cleanedRow))) {
                $cleaned[] = $cleanedRow;
            }
        }
        
        return $cleaned;
    }

    /**
     * Export data to CSV
     * 
     * @param array $data
     * @param array $headers
     * @param string $filename
     * @return void
     */
    public function export(array $data, array $headers, string $filename = 'export.csv'): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        // Write headers
        fputcsv($output, $headers);
        
        // Write data
        foreach ($data as $row) {
            $csvRow = [];
            foreach ($headers as $header) {
                $csvRow[] = $row[$header] ?? '';
            }
            fputcsv($output, $csvRow);
        }
        
        fclose($output);
        exit;
    }
}

