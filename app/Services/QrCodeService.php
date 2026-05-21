<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeService
{
    public function buildDataUri(string $data, int $size = 300): string
    {
        $pngDataUri = $this->buildPngDataUri($data, $size);
        if ($pngDataUri) {
            return $pngDataUri;
        }

        $builder = new Builder(writer: new SvgWriter());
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

        try {
            $builder = new Builder(writer: new PngWriter());
            $result = $builder->build(
                data: $data,
                size: $size,
                margin: 10,
            );

            return $result->getDataUri();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
