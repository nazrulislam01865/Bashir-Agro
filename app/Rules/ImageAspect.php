<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ImageAspect implements ValidationRule
{
    private function __construct(
        private readonly ?int $ratioWidth = null,
        private readonly ?int $ratioHeight = null,
        private readonly bool $landscape = false,
        private readonly ?string $message = null,
    ) {
    }

    public static function ratio(int $width, int $height, ?string $message = null): self
    {
        return new self($width, $height, false, $message);
    }

    public static function landscape(?string $message = null): self
    {
        return new self(null, null, true, $message);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $path = $value instanceof UploadedFile ? $value->getRealPath() : (is_string($value) ? $value : null);

        if (! $path || ! is_file($path)) {
            $fail('The :attribute must be a valid image.');

            return;
        }

        $dimensions = $this->readDimensions($path, $value instanceof UploadedFile ? $value->getClientOriginalExtension() : null);

        if ($dimensions === []) {
            $fail('The :attribute dimensions could not be read. Please upload a valid image.');

            return;
        }

        foreach ($dimensions as [$width, $height]) {
            $matches = $this->landscape
                ? $width > $height
                : ($this->ratioWidth !== null
                    && $this->ratioHeight !== null
                    && ($width * $this->ratioHeight) === ($height * $this->ratioWidth));

            if (! $matches) {
                $fail($this->message ?? 'The :attribute aspect ratio is not suitable for this section.');

                return;
            }
        }
    }

    /**
     * @return array<int, array{0:int, 1:int}>
     */
    private function readDimensions(string $path, ?string $extension = null): array
    {
        $extension = strtolower((string) $extension);

        if ($extension === 'ico' || $this->looksLikeIco($path)) {
            return $this->readIcoDimensions($path);
        }

        $size = @getimagesize($path);

        if (! is_array($size) || empty($size[0]) || empty($size[1])) {
            return [];
        }

        return [[(int) $size[0], (int) $size[1]]];
    }

    private function looksLikeIco(string $path): bool
    {
        $handle = @fopen($path, 'rb');

        if (! $handle) {
            return false;
        }

        $header = fread($handle, 4);
        fclose($handle);

        return $header === "\x00\x00\x01\x00";
    }

    /**
     * ICO files can contain several sizes. Every embedded image must be square.
     *
     * @return array<int, array{0:int, 1:int}>
     */
    private function readIcoDimensions(string $path): array
    {
        $handle = @fopen($path, 'rb');

        if (! $handle) {
            return [];
        }

        $header = fread($handle, 6);

        if (strlen($header) !== 6) {
            fclose($handle);

            return [];
        }

        $parts = unpack('vreserved/vtype/vcount', $header);
        $count = (int) ($parts['count'] ?? 0);

        if (($parts['reserved'] ?? 1) !== 0 || ($parts['type'] ?? 0) !== 1 || $count < 1) {
            fclose($handle);

            return [];
        }

        $dimensions = [];

        for ($index = 0; $index < $count; $index++) {
            $entry = fread($handle, 16);

            if (strlen($entry) !== 16) {
                fclose($handle);

                return [];
            }

            $width = ord($entry[0]) ?: 256;
            $height = ord($entry[1]) ?: 256;
            $dimensions[] = [$width, $height];
        }

        fclose($handle);

        return $dimensions;
    }
}
