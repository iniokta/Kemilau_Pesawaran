<?php
/**
 * Response Generator - Menghasilkan respons chatbot
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

class ResponseGenerator {

    private $greetings = [
        "Halo! 👋 Selamat datang di Pesawaran SmartTour. Mau cari wisata apa hari ini?",
        "Hai! 😊 Saya siap membantu kamu menemukan destinasi wisata terbaik di Pesawaran!",
        "Halo! 🌊 Ada yang bisa saya bantu tentang wisata di Pesawaran?",
    ];

    private $thanks = [
        "Sama-sama! 😊 Semoga liburannya menyenangkan!",
        "Terima kasih kembali! 🙏 Jangan lupa kunjungi Pesawaran ya!",
        "Senang bisa membantu! 🌴 Selamat berlibur!",
    ];

    private $notFound = [
        "Maaf, saya belum menemukan wisata yang sesuai. 😅 Coba kata kunci lain ya!",
        "Hmm, belum ada hasil yang cocok. 🤔 Coba tanyakan dengan kata kunci berbeda!",
    ];

    private $suggestions = [
        "🏖️ Pantai murah",
        "💧 Air terjun",
        "🤿 Snorkeling",
        "📸 Spot foto",
        "🌿 Wisata alam",
        "🍽️ Kuliner",
    ];

    public function generateGreeting(): array {
        return [
            'type' => 'greeting',
            'text' => $this->greetings[array_rand($this->greetings)],
            'suggestions' => $this->suggestions,
            'destinations' => []
        ];
    }

    public function generateThanks(): array {
        return [
            'type' => 'thanks',
            'text' => $this->thanks[array_rand($this->thanks)],
            'suggestions' => [],
            'destinations' => []
        ];
    }

    public function generateNotFound(): array {
        return [
            'type' => 'not_found',
            'text' => $this->notFound[array_rand($this->notFound)] . "\n\n💡 Coba tanyakan:",
            'suggestions' => $this->suggestions,
            'destinations' => []
        ];
    }

    public function generateDestinationList(array $destinations, array $intents): array {
        $intentLabels = array_map(fn($i) => $i['intent'], $intents);
        $text = $this->buildIntroText($intentLabels);
        $text .= " Berikut rekomendasinya:\n";

        $formatted = [];
        foreach ($destinations as $dest) {
            $formatted[] = [
                'id' => $dest['id_destinasi'],
                'nama' => $dest['nama_destinasi'],
                'kategori' => $dest['nama_kategori'] ?? '',
                'icon' => $dest['icon'] ?? '📍',
                'harga' => (int)$dest['harga_tiket'],
                'harga_formatted' => formatRupiah($dest['harga_tiket']),
                'rating' => (float)$dest['rating'],
                'kecamatan' => $dest['kecamatan'] ?? '',
                'slug' => $dest['slug'],
                'foto' => $dest['foto_utama'] ?? '',
                'deskripsi' => truncate($dest['deskripsi'], 120)
            ];
        }

        return [
            'type' => 'destination_list',
            'text' => $text,
            'destinations' => $formatted,
            'suggestions' => ['📋 Lihat semua wisata', '💰 Wisata murah', '⭐ Rating tertinggi'],
            'count' => count($formatted)
        ];
    }

    public function generateDestinationDetail(array $dest, array $fasilitas): array {
        $text = "📍 **{$dest['nama_destinasi']}**\n\n";
        $text .= "{$dest['deskripsi']}\n\n";
        $text .= "💰 Tiket: " . formatRupiah($dest['harga_tiket']) . "\n";
        $text .= "🅿️ Parkir: " . formatRupiah($dest['harga_parkir']) . "\n";
        $text .= "⏰ Jam: {$dest['jam_buka']}\n";
        $text .= "📅 Buka: {$dest['hari_operasional']}\n";
        $text .= "📍 Lokasi: {$dest['alamat']}, Kec. {$dest['kecamatan']}\n";
        $text .= "⭐ Rating: {$dest['rating']}/5\n";

        if (!empty($fasilitas)) {
            $text .= "\n🏷️ Fasilitas:\n";
            foreach ($fasilitas as $f) {
                $text .= "  {$f['icon']} {$f['nama_fasilitas']}";
                if (!empty($f['keterangan'])) $text .= " - {$f['keterangan']}";
                $text .= "\n";
            }
        }

        $mapsUrl = '';
        if (!empty($dest['koordinat_lat']) && !empty($dest['koordinat_lng'])) {
            $mapsUrl = "https://www.google.com/maps?q={$dest['koordinat_lat']},{$dest['koordinat_lng']}";
            $text .= "\n🗺️ Lihat di Google Maps";
        }

        return [
            'type' => 'destination_detail',
            'text' => $text,
            'destination' => [
                'id' => $dest['id_destinasi'],
                'nama' => $dest['nama_destinasi'],
                'kategori' => $dest['nama_kategori'] ?? '',
                'icon' => $dest['icon'] ?? '📍',
                'harga' => (int)$dest['harga_tiket'],
                'harga_formatted' => formatRupiah($dest['harga_tiket']),
                'harga_parkir_formatted' => formatRupiah($dest['harga_parkir']),
                'rating' => (float)$dest['rating'],
                'kecamatan' => $dest['kecamatan'],
                'alamat' => $dest['alamat'],
                'jam_buka' => $dest['jam_buka'],
                'hari' => $dest['hari_operasional'],
                'slug' => $dest['slug'],
                'foto' => $dest['foto_utama'] ?? '',
                'deskripsi' => $dest['deskripsi'],
                'maps_url' => $mapsUrl,
                'fasilitas' => $fasilitas
            ],
            'suggestions' => ['🏖️ Wisata lain', '💰 Wisata murah', '📸 Spot foto'],
            'destinations' => []
        ];
    }

    private function buildIntroText(array $intents): string {
        $parts = [];
        foreach ($intents as $intent) {
            switch ($intent) {
                case 'CARI_PANTAI': $parts[] = 'pantai'; break;
                case 'CARI_AIRTERJUN': $parts[] = 'air terjun'; break;
                case 'CARI_SNORKELING': $parts[] = 'snorkeling'; break;
                case 'CARI_PULAU': $parts[] = 'pulau'; break;
                case 'CARI_KULINER': $parts[] = 'kuliner'; break;
                case 'CARI_MURAH': $parts[] = 'harga terjangkau'; break;
                case 'CARI_HEALING': $parts[] = 'healing & relaksasi'; break;
                case 'CARI_FOTO': $parts[] = 'spot foto'; break;
                case 'CARI_KELUARGA': $parts[] = 'wisata keluarga'; break;
                case 'CARI_EDUKASI': $parts[] = 'wisata edukasi'; break;
                case 'CARI_BUDAYA': $parts[] = 'wisata budaya'; break;
                case 'CARI_ALAM': $parts[] = 'wisata alam'; break;
            }
        }
        if (empty($parts)) return "🌟 Saya menemukan beberapa wisata untukmu!";
        $label = implode(' + ', $parts);
        return "🌟 Rekomendasi {$label} di Pesawaran!";
    }
}
