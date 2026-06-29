<?php

namespace App\Actions\Imoveis;

use App\Services\TenantContext;
use App\Support\MediaStorage;
use Illuminate\Http\UploadedFile;

class ProcessImovelFoto
{
    private const MAX_WIDTH = 1920;

    private const THUMB_WIDTH = 480;

    /**
     * @return array{path: string, thumb_path: string}
     */
    public function execute(UploadedFile $file, int $imovelId, ?int $imobiliariaId = null): array
    {
        return $this->executeFromPath($file->getPathname(), $imovelId, $imobiliariaId ?? TenantContext::id());
    }

    /**
     * @return array{path: string, thumb_path: string}
     */
    public function executeFromPath(string $pathname, int $imovelId, ?int $imobiliariaId = null): array
    {
        $info = @getimagesize($pathname);

        if ($info === false) {
            abort(422, 'O arquivo enviado não é uma imagem válida.');
        }

        $source = $this->createImage($pathname, $info[2]);

        if (! $source) {
            abort(422, 'Não foi possível processar a imagem.');
        }

        $main = $this->resize($source, self::MAX_WIDTH, $info[0], $info[1]);
        $thumb = $this->resize($source, self::THUMB_WIDTH, $info[0], $info[1]);

        imagedestroy($source);

        $base = MediaStorage::tenantPath($imobiliariaId, 'imoveis/'.$imovelId.'/'.uniqid('foto_', true));
        $path = $base.'.jpg';
        $thumbPath = $base.'_thumb.jpg';

        $mainStream = $this->toJpegStream($main);
        $thumbStream = $this->toJpegStream($thumb);

        imagedestroy($main);
        imagedestroy($thumb);

        MediaStorage::disk()->put($path, $mainStream);
        MediaStorage::disk()->put($thumbPath, $thumbStream);

        return ['path' => $path, 'thumb_path' => $thumbPath];
    }

    /**
     * @param  resource|\GdImage  $image
     * @return resource|\GdImage
     */
    private function resize($image, int $maxWidth, int $origWidth, int $origHeight)
    {
        if ($origWidth <= $maxWidth) {
            $width = $origWidth;
            $height = $origHeight;
        } else {
            $width = $maxWidth;
            $height = (int) round($origHeight * ($maxWidth / $origWidth));
        }

        $canvas = imagecreatetruecolor($width, $height);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);

        return $canvas;
    }

    /**
     * @return resource|\GdImage|false
     */
    private function createImage(string $path, int $type)
    {
        return match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            default => false,
        };
    }

    /**
     * @param  resource|\GdImage  $image
     */
    private function toJpegStream($image): string
    {
        ob_start();
        imagejpeg($image, null, 85);
        $contents = ob_get_clean();

        return $contents ?: '';
    }
}
