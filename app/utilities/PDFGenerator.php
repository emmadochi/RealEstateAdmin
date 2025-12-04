<?php
/**
 * PDF Generator Utility
 *
 * Thin wrapper around Dompdf with sensible defaults
 */

namespace App\Utilities;

use Dompdf\Dompdf;
use Dompdf\Options;
use RuntimeException;

class PDFGenerator
{
    private string $storagePath;
    private Dompdf $dompdf;

    public function __construct(?string $storagePath = null)
    {
        if (!class_exists(Dompdf::class)) {
            throw new RuntimeException(
                'Dompdf is not installed. Run `composer install` to pull in dompdf/dompdf.'
            );
        }

        $this->storagePath = $storagePath ?? BASE_PATH . '/storage/pdfs';
        $this->ensureStoragePath();

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $this->dompdf = new Dompdf($options);
    }

    /**
     * Render raw HTML to PDF
     */
    public function renderHtml(string $html, string $fileName, bool $stream = false): string
    {
        $fileName = str_ends_with(strtolower($fileName), '.pdf') ? $fileName : "{$fileName}.pdf";

        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();

        $output = $this->dompdf->output();
        $filePath = $this->storagePath . '/' . $fileName;
        file_put_contents($filePath, $output);

        if ($stream) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . $fileName . '"');
            echo $output;
            exit;
        }

        return $filePath;
    }

    /**
     * Render a view file to PDF
     */
    public function renderView(string $view, array $data = [], string $fileName = null, bool $stream = false): string
    {
        $viewPath = $this->resolveViewPath($view);

        if (!file_exists($viewPath)) {
            throw new RuntimeException("PDF view not found: {$viewPath}");
        }

        ob_start();
        extract($data);
        include $viewPath;
        $html = ob_get_clean();

        $fileName = $fileName ?? uniqid('pdf_', true) . '.pdf';
        return $this->renderHtml($html, $fileName, $stream);
    }

    private function ensureStoragePath(): void
    {
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0775, true);
        }
    }

    private function resolveViewPath(string $view): string
    {
        $normalized = str_replace('.', '/', trim($view, '/'));
        return BASE_PATH . '/app/views/' . $normalized . '.php';
    }
}


