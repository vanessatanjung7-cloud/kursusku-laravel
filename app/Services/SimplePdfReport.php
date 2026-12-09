<?php

namespace App\Services;

class SimplePdfReport
{
    /** @param list<string> $lines */
    public function make(array $lines): string
    {
        $normalized = [];
        foreach ($lines as $line) {
            $line = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $line) ?: preg_replace('/[^\x20-\x7E]/', '', $line);
            foreach (explode("\n", wordwrap($line, 105, "\n", true)) as $wrapped) {
                $normalized[] = $wrapped;
            }
        }

        $pages = array_chunk($normalized ?: ['Tidak ada data untuk filter ini.'], 50);
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pageIds = [];
        foreach ($pages as $index => $pageLines) {
            $pageId = 4 + ($index * 2);
            $contentId = $pageId + 1;
            $pageIds[] = "{$pageId} 0 R";

            $commands = [
                'BT',
                '/F1 9 Tf',
                '40 755 Td',
                '12 TL',
            ];
            foreach ($pageLines as $line) {
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
                $commands[] = "({$escaped}) Tj";
                $commands[] = 'T*';
            }
            $commands[] = 'ET';
            $content = implode("\n", $commands);

            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = "<< /Length ".strlen($content)." >>\nstream\n{$content}\nendstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageIds).'] /Count '.count($pageIds).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $size = max(array_keys($objects)) + 1;
        $pdf .= "xref\n0 {$size}\n0000000000 65535 f \n";
        for ($id = 1; $id < $size; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id] ?? 0);
        }
        $pdf .= "trailer\n<< /Size {$size} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
