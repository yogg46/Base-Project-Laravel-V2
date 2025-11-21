<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Exception;

trait EncryptionTrait
{
    /**
     * Enkripsi data menggunakan AES_ENCRYPT.
     *
     * @param string $data
     * @return \Illuminate\Database\Query\Expression
     * @throws Exception
     */

    //  pemanggilan pakai $this-> di component/controller
    public function encryptData($data)
    {
        $key = config('encryption.encryption_key');
        if (!$key) {
            throw new Exception('AES_ENCRYPTION_KEY Tidak Ditemukan');
        }

        $encryptedData = DB::select("SELECT HEX(AES_ENCRYPT(?, ?)) AS encrypted_data", [$data, $key]);
        return $encryptedData[0]->encrypted_data ?? null;
    }

    //  pemanggilan pakai $this-> di component/controller
    public function decryptData($encryptedData)
    {
        $key = config('encryption.encryption_key');
        if (!$key) {
            throw new Exception('AES_ENCRYPTION_KEY Tidak Ditemukan');
        }

        $decryptedData = DB::select("SELECT AES_DECRYPT(UNHEX(?), ?) AS decrypted_data", [$encryptedData, $key]);
        return $decryptedData[0]->decrypted_data ?? null;
    }

        //  pemanggilan tanpa $this-> di blade (didaftarkan dulu pada AppServiceProvider)
    public static function decrypted($encryptedData)
    {
        $key = config('encryption.encryption_key');
        if (!$key) {
            throw new Exception('AES_ENCRYPTION_KEY Tidak Ditemukan');
        }

        $decryptedData = DB::select("SELECT AES_DECRYPT(UNHEX(?), ?) AS decrypted_data", [$encryptedData, $key]);
        return $decryptedData[0]->decrypted_data ?? null;
    }
}
