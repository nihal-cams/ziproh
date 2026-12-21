<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class RecruitmentDocument implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Please select a valid document.');

            return;
        }

        $path = $value->getRealPath();
        $mime = $value->getMimeType();
        $valid = match (strtolower($value->getClientOriginalExtension())) {
            'pdf' => $mime === 'application/pdf' && file_get_contents($path, false, null, 0, 5) === '%PDF-',
            'doc' => in_array($mime, ['application/msword', 'application/x-ole-storage', 'application/CDFV2'], true)
                && file_get_contents($path, false, null, 0, 8) === hex2bin('d0cf11e0a1b11ae1')
                && str_contains(file_get_contents($path), mb_convert_encoding('WordDocument', 'UTF-16LE', 'UTF-8')),
            'docx' => $this->isWordPackage($path),
            default => false,
        };
        if (! $valid) {
            $fail('Choose a PDF, DOC or DOCX document whose contents match its extension.');
        }
    }

    private function isWordPackage(string $path): bool
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            return false;
        }
        try {
            $types = $zip->statName('[Content_Types].xml');
            if (! $types || $types['size'] > 65536 || $zip->locateName('word/document.xml') === false
                || $zip->locateName('word/vbaProject.bin') !== false) {
                return false;
            }
            $xml = $zip->getFromName('[Content_Types].xml', 65536);
            if (! $xml || stripos($xml, '<!DOCTYPE') !== false) {
                return false;
            }
            $document = new \DOMDocument;
            if (! $document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
                return false;
            }
            foreach ($document->getElementsByTagNameNS('http://schemas.openxmlformats.org/package/2006/content-types', 'Override') as $part) {
                if ($part->getAttribute('PartName') === '/word/document.xml'
                    && $part->getAttribute('ContentType') === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml') {
                    return true;
                }
            }

            return false;
        } finally {
            $zip->close();
        }
    }
}
