<?php

namespace App\Support;

use DOMDocument;
use HTMLPurifier;
use HTMLPurifier_Config;

class LegalPageContent
{
    public static function clean(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'p,br,h2,h3,h4,h5,h6,strong,em,b,i,u,ul,ol,li,a[href|title|target|rel],div[class],table[class],caption,thead,tbody,tfoot,tr,th[scope|colspan|rowspan],td[colspan|rowspan]');
        $config->set('Attr.AllowedClasses', ['table-responsive', 'table', 'table-compact', 'table-bordered', 'align-middle']);
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
        $clean = (new HTMLPurifier($config))->purify($html);

        if ($clean === '') {
            return '';
        }

        // Keep tables inserted by the editor styled like the existing Privacy table.
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8"><div id="legal-content">'.$clean.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            foreach ($document->getElementsByTagName('table') as $table) {
                $table->setAttribute('class', 'table table-compact table-bordered align-middle');
                if ($table->parentNode->getAttribute('class') !== 'table-responsive') {
                    $wrapper = $document->createElement('div');
                    $wrapper->setAttribute('class', 'table-responsive');
                    $table->parentNode->replaceChild($wrapper, $table);
                    $wrapper->appendChild($table);
                }
            }
            foreach ($document->getElementsByTagName('a') as $link) {
                if ($link->getAttribute('target') === '_blank') {
                    $link->setAttribute('rel', 'noopener noreferrer');
                }
            }
            $result = '';
            foreach ($document->getElementById('legal-content')->childNodes as $node) {
                $result .= $document->saveHTML($node);
            }

            return $result;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}
