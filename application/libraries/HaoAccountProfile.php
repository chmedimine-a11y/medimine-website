<?php

final class HaoAccountProfile
{
    private const MAX_UPLOAD = 2097152;
    private const MAX_PIXELS = 12000000;
    private $key;

    public function __construct($key)
    {
        if (!is_string($key) || strlen($key) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
            throw new RuntimeException('HAO account profile key unavailable.');
        }
        $this->key = $key;
    }

    public function seal($data, $member, $field)
    {
        $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
        return $nonce . sodium_crypto_aead_xchacha20poly1305_ietf_encrypt($data, 'hao-profile:' . $member . ':' . $field, $nonce, $this->key);
    }

    public function open($sealed, $member, $field)
    {
        $nonceLength = SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES;
        $plain = strlen($sealed) > $nonceLength ? sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(substr($sealed, $nonceLength), 'hao-profile:' . $member . ':' . $field, substr($sealed, 0, $nonceLength), $this->key) : false;
        if ($plain === false) {
            throw new RuntimeException('HAO account profile data could not be opened.');
        }
        return $plain;
    }

    public static function digits($value)
    {
        return strtr(trim($value), ['০'=>'0','১'=>'1','২'=>'2','৩'=>'3','৪'=>'4','৫'=>'5','৬'=>'6','৭'=>'7','৮'=>'8','৯'=>'9']);
    }

    public static function identifier($value)
    {
        $normalized = self::digits($value);
        if ($normalized !== '' && !preg_match('/^[0-9]{8,20}$/D', $normalized)) {
            throw new InvalidArgumentException('identifier');
        }
        return $normalized;
    }

    public static function upload(array $file, $kind)
    {
        $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($code === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $path = $file['tmp_name'] ?? '';
        if ($code !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
            throw new InvalidArgumentException($kind);
        }
        $bytes = file_get_contents($path, false, null, 0, self::MAX_UPLOAD + 1);
        if ($bytes === false || $bytes === '' || strlen($bytes) > self::MAX_UPLOAD) {
            throw new InvalidArgumentException($kind);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        if ($kind === 'tax_certificate' && $mime === 'application/pdf' && strncmp($bytes, '%PDF-', 5) === 0) {
            return ['mime'=>$mime, 'bytes'=>$bytes];
        }
        $size = @getimagesizefromstring($bytes);
        if (!$size || !in_array($mime, ['image/jpeg','image/png'], true) || $mime !== $size['mime'] || $size[0] * $size[1] > self::MAX_PIXELS) {
            throw new InvalidArgumentException($kind);
        }
        $source = @imagecreatefromstring($bytes);
        if (!$source) {
            throw new InvalidArgumentException($kind);
        }
        $maxSide = $kind === 'photo' ? 512 : 2400;
        $scale = min(1, $maxSide / max($size[0], $size[1]));
        $width = max(1, (int)round($size[0] * $scale));
        $height = max(1, (int)round($size[1] * $scale));
        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
        imagecopyresampled($image, $source, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
        ob_start();
        $encoded = imagejpeg($image, null, 88);
        $bytes = ob_get_clean();
        if (!$encoded || $bytes === '' || strlen($bytes) > self::MAX_UPLOAD) {
            throw new InvalidArgumentException($kind);
        }
        return ['mime'=>'image/jpeg', 'bytes'=>$bytes];
    }
}
