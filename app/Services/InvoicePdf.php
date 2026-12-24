<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\File;

class InvoicePdf
{
    /** Renders the order invoice and returns the raw PDF bytes. */
    public function render(Order $order): string
    {
        $order->loadMissing('items');

        $fontDirectory = storage_path('app/dompdf');
        File::ensureDirectoryExists($fontDirectory);

        $options = new Options;
        $options->set('defaultFont', 'Inter');
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('fontDir', $fontDirectory);
        $options->set('fontCache', $fontDirectory);
        $options->set('chroot', base_path());

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('admin.orders.invoice_pdf', [
            'order' => $order,
            'fontPath' => resource_path('fonts/pdf'),
            'heroImage' => $this->invoiceGradientImage(Setting::get('color_primary'), Setting::get('color_accent'), 1100, 270, true),
            'barImage' => $this->invoiceGradientImage(Setting::get('color_primary'), Setting::get('color_accent'), 600, 8, false),
        ])->render());
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return $pdf->output();
    }

    /**
     * Builds the invoice header gradient (or the thin footer bar) as a PNG data URI, since dompdf cannot paint CSS gradients.
     */
    private function invoiceGradientImage(?string $primary, ?string $accent, int $width, int $height, bool $hero): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $isHex = fn (?string $value): bool => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', (string) $value);
        $primary = $isHex($primary) ? $primary : '#0B3A8C';
        $accent = $isHex($accent) ? $accent : '#F5A800';
        $toRgb = fn (string $hex): array => [hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2))];
        $mix = fn (array $from, array $to, float $amount): array => array_map(fn (int $a, int $b): int => (int) round($a + ($b - $a) * $amount), $from, $to);

        $base = $toRgb($primary);
        $gold = $toRgb($accent);

        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, true);

        if ($hero) {
            $stops = [[0.0, $mix($base, [0, 0, 0], 0.22)], [0.55, $base], [1.0, $mix($base, [255, 255, 255], 0.30)]];
            $angle = deg2rad(125);
            $dx = sin($angle);
            $dy = -cos($angle);
            $length = abs($width * $dx) + abs($height * $dy);
        } else {
            $stops = [[0.0, $base], [1.0, $gold]];
        }

        $colorAt = function (float $t) use ($stops): array {
            $t = max(0.0, min(1.0, $t));
            for ($i = 1; $i < count($stops); $i++) {
                if ($t <= $stops[$i][0]) {
                    $span = $stops[$i][0] - $stops[$i - 1][0];

                    return $this->mixRgb($stops[$i - 1][1], $stops[$i][1], $span > 0 ? ($t - $stops[$i - 1][0]) / $span : 0);
                }
            }

            return $stops[count($stops) - 1][1];
        };

        if ($hero) {
            for ($y = 0; $y < $height; $y++) {
                for ($x = 0; $x < $width; $x++) {
                    $t = (($x - $width / 2) * $dx + ($y - $height / 2) * $dy) / $length + 0.5;
                    [$r, $g, $b] = $colorAt($t);
                    imagesetpixel($image, $x, $y, ($r << 16) | ($g << 8) | $b);
                }
            }

            $scale = $width / 734;
            $white = imagecolorallocatealpha($image, 255, 255, 255, 115);
            imagefilledellipse($image, (int) (($width / $scale - 70) * $scale), (int) (10 * $scale), (int) (320 * $scale), (int) (320 * $scale), $white);
            $goldFill = imagecolorallocatealpha($image, $gold[0], $gold[1], $gold[2], 92);
            imagefilledellipse($image, (int) ((0.38 * 734 + 100) * $scale), (int) (($height / $scale + 30) * $scale), (int) (200 * $scale), (int) (200 * $scale), $goldFill);
        } else {
            for ($x = 0; $x < $width; $x++) {
                [$r, $g, $b] = $colorAt($x / max(1, $width - 1));
                imageline($image, $x, 0, $x, $height, ($r << 16) | ($g << 8) | $b);
            }
        }

        ob_start();
        imagepng($image);
        $png = (string) ob_get_clean();

        return 'data:image/png;base64,'.base64_encode($png);
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $from
     * @param  array{0: int, 1: int, 2: int}  $to
     * @return array{0: int, 1: int, 2: int}
     */
    private function mixRgb(array $from, array $to, float $amount): array
    {
        return [
            (int) round($from[0] + ($to[0] - $from[0]) * $amount),
            (int) round($from[1] + ($to[1] - $from[1]) * $amount),
            (int) round($from[2] + ($to[2] - $from[2]) * $amount),
        ];
    }
}
