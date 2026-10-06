<?php

namespace App\Helpers;

use Spatie\PdfToImage\Pdf;

class PdfHelper
{
    /**
     * Convert PDF (string) to image (jpg/png) and return response download.
     */
    public static function pdfToImage($pdfContent, $filename = 'invoice.jpg', $page = 1)
    {
        // Simpan PDF ke file sementara
        $tmpPdf = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($tmpPdf, $pdfContent);

        // Konversi ke image
        $pdf = new Pdf($tmpPdf);
        $tmpImg = $tmpPdf . '.jpg';
        $pdf->setPage($page)->saveImage($tmpImg);

        // Crop otomatis area hitam menggunakan ImageMagick (convert -trim)
        $croppedImg = $tmpPdf . '_cropped.jpg';
        $cmd = "convert \"$tmpImg\" -fuzz 10% -trim +repage \"$croppedImg\"";
        exec($cmd);

        // Ambil hasil image (hasil crop jika ada, fallback ke asli jika gagal)
        if (file_exists($croppedImg)) {
            $imageContent = file_get_contents($croppedImg);
            @unlink($croppedImg);
        } else {
            $imageContent = file_get_contents($tmpImg);
        }

        // Hapus file sementara
        @unlink($tmpPdf);
        @unlink($tmpImg);

        // Return response image
        return response($imageContent)
            ->header('Content-Type', 'image/jpeg')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}