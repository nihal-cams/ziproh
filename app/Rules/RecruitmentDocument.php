<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class RecruitmentDocument implements ValidationRule
{
    public function __construct(private readonly bool $allowImages = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Please select a valid document.');

            return;
        }

        $path = $value->getRealPath();
        $mime = (string) $value->getMimeType();
        if (! $path || ! is_readable($path) || filesize($path) === 0) {
            $fail('Please select a non-empty, readable file.');
            return;
        }
        $valid = match (strtolower($value->getClientOriginalExtension())) {
            'pdf' => $mime === 'application/pdf' && file_get_contents($path, false, null, 0, 5) === '%PDF-',
            'doc' => in_array($mime, ['application/msword', 'application/x-ole-storage', 'application/CDFV2'], true)
                && file_get_contents($path, false, null, 0, 8) === hex2bin('d0cf11e0a1b11ae1')
                && str_contains(file_get_contents($path), mb_convert_encoding('WordDocument', 'UTF-16LE', 'UTF-8')),
            'docx' => $this->isWordPackage($path),
            'jpg', 'jpeg' => $this->allowImages && $this->isImage($path, $mime, 'image/jpeg', IMAGETYPE_JPEG),
            'png' => $this->allowImages && $this->isImage($path, $mime, 'image/png', IMAGETYPE_PNG),
            'webp' => $this->allowImages && $this->isImage($path, $mime, 'image/webp', IMAGETYPE_WEBP),
            default => false,
        };
        if (! $valid) {
            $fail($this->allowImages
                ? 'Choose a PDF, DOC, DOCX, JPG, JPEG, PNG or WebP file whose contents match its extension.'
                : 'Choose a PDF, DOC or DOCX document whose contents match its extension.');
        }
    }

    private function isImage(string $path, string $mime, string $expectedMime, int $expectedType): bool
    {
        if ($mime !== $expectedMime) {
            return false;
        }
        $image = @getimagesize($path);

        if ($image === false || $image[0] < 1 || $image[1] < 1 || $image[2] !== $expectedType
            || max($image[0], $image[1]) > config('public_submissions.images.max_dimension')
            || $image[0] * $image[1] > config('public_submissions.images.max_pixels')) {
            return false;
        }
        return true;
    }

    private function isWordPackage(string $path): bool
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            return false;
        }
        try {
            if ($zip->numFiles > config('public_submissions.docx.max_entries')) {
                return false;
            }
            $total = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entry = $zip->statIndex($i);
                if (! $entry || ($entry['encryption_method'] ?? 0) !== 0) {
                    return false;
                }
                $total += $entry['size'];
                if ($total > config('public_submissions.docx.max_expanded_bytes') || str_ends_with(strtolower($entry['name']), 'vbaproject.bin')) {
                    return false;
                }
            }
            $wordEntry = $zip->statName('word/document.xml');
            if (! $wordEntry || $wordEntry['size'] > config('public_submissions.docx.max_document_xml_bytes')) {
                return false;
            }
            $wordXml = $zip->getFromName('word/document.xml');
            $word = new \DOMDocument;
            if (! $wordXml || stripos($wordXml, '<!DOCTYPE') !== false
                || ! $word->loadXML($wordXml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
                || $word->documentElement->localName !== 'document'
                || ! in_array($word->documentElement->namespaceURI, [
                    'http://schemas.openxmlformats.org/wordprocessingml/2006/main',
                    'http://purl.oclc.org/ooxml/wordprocessingml/main',
                ], true)) {
                return false;
            }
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
