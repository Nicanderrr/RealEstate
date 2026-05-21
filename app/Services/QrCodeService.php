<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeService
{
    public function buildDataUri(string $data, int $size = 300): string
    {
        $writer = extension_loaded('gd') ? new PngWriter() : new SvgWriter();
        $builder = new Builder(writer: $writer);
        $result = $builder->build(
            data: $data,
            size: $size,
            margin: 10,
        );

        return $result->getDataUri();
    }

    public function buildPngDataUri(string $data, int $size = 300): ?string
    {
        if (!extension_loaded('gd')) {
            return null;
        }

        $builder = new Builder(writer: new PngWriter());
        $result = $builder->build(
            data: $data,
            size: $size,
            margin: 10,
        );

        return $result->getDataUri();
    }
}
