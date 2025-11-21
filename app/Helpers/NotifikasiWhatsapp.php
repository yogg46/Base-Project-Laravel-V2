<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Helpers\EncryptionTrait;

class NotifikasiWhatsapp
{
    use EncryptionTrait;

    /**
     * Kirim pesan WhatsApp melalui Baileys Gateway.
     *
     * @param string $phone Nomor tujuan (format internasional, tanpa +)
     * @param string $message Pesan teks
     * @return array
     */
    public static function kirimPesan(string $phone, string $message): array
    {
        // Jika $phone kemungkinan terenkripsi, coba decrypt
        if (strlen($phone) > 13) {
            try {
                // $phone = ucwords(strtolower((new self)->decryptData($phone)));
                $phone = (new self)->decryptData($phone);
            } catch (\Throwable $e) {
                Log::warning("⚠️ Gagal decrypt nomor tujuan: {$e->getMessage()}");
            }
        }
        // Pastikan hanya angka (hapus spasi, +, tanda lain)
        $phone = preg_replace('/\D/', '', $phone);

        // Jika nomor diawali 0, ubah ke format internasional (62)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        try {

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('LARAVEL_API_KEY'),
                 'verify' => true,
            ])->post(env('SEND_URL'), [
                'to'   => $phone,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info("✅ Pesan WA berhasil dikirim ke {$phone}", ['response' => $response->json()]);
                return [
                    'success' => true,
                    'message' => 'Pesan berhasil dikirim',
                    'data'    => $response->json(),
                ];
            }

            Log::warning("⚠️ Gagal kirim pesan WA ke {$phone}", ['response' => $response->body()]);
            return [
                'success' => false,
                'message' => 'Gagal kirim pesan',
                'data'    => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error("❌ Exception kirim pesan WA ke {$phone}: {$e->getMessage()}");
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengirim pesan',
                'data'    => $e->getMessage(),
            ];
        }
    }

    /**
     * Kirim gambar via WhatsApp.
     *
     * @param string $phone Nomor tujuan
     * @param string $imageUrl URL gambar
     * @param string|null $caption Caption opsional
     * @return array
     */
    public static function kirimGambar(string $phone, string $imageUrl, ?string $caption = null): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('LARAVEL_API_KEY'),
            ])->post(env('SEND_URL'), [
                'to'      => $phone,
                'image'   => $imageUrl,
                'caption' => $caption,
            ]);

            if ($response->successful()) {
                Log::info("✅ Gambar berhasil dikirim ke {$phone}", ['response' => $response->json()]);
                return [
                    'success' => true,
                    'message' => 'Gambar berhasil dikirim',
                    'data'    => $response->json(),
                ];
            }

            Log::warning("⚠️ Gagal kirim gambar ke {$phone}", ['response' => $response->body()]);
            return [
                'success' => false,
                'message' => 'Gagal kirim gambar',
                'data'    => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error("❌ Exception kirim gambar ke {$phone}: {$e->getMessage()}");
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengirim gambar',
                'data'    => $e->getMessage(),
            ];
        }
    }
}
