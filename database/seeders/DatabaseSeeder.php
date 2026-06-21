<?php

namespace Database\Seeders;

use App\Models\BasisPengetahuan;
use App\Models\Gejala;
use App\Models\Kerusakan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sistempakar.com',
            'password' => bcrypt('password'),
        ]);

        $kerusakanData = [
            ['kode' => 'K01', 'nama_kerusakan' => 'LCD', 'deskripsi' => 'Kerusakan pada layar LCD laptop yang menyebabkan tampilan tidak normal seperti garis-garis, bintik, redup, atau berkedip.', 'solusi' => 'Segera bawa ke tempat servis untuk pemeriksaan lebih lanjut. Kerusakan LCD biasanya memerlukan penggantian panel layar. Hindari menekan-nekan layar agar tidak memperparah kerusakan.'],
            ['kode' => 'K02', 'nama_kerusakan' => 'Keyboard', 'deskripsi' => 'Kerusakan pada keyboard laptop yang menyebabkan tombol tidak berfungsi normal, lengket, atau menghasilkan karakter ganda.', 'solusi' => 'Bersihkan keyboard dari debu dan kotoran menggunakan blower atau kuas halus. Jika tombol masih tidak berfungsi, lakukan penggantian keyboard di tempat servis terdekat.'],
            ['kode' => 'K03', 'nama_kerusakan' => 'Overheating', 'deskripsi' => 'Kondisi laptop yang mengalami panas berlebih akibat kipas pendingin tidak berfungsi optimal atau thermal paste mengering.', 'solusi' => 'Matikan laptop dan biarkan dingin. Bersihkan ventilasi dan kipas dari debu. Gunakan cooling pad. Jika masih terjadi, bawa ke servis untuk penggantian thermal paste atau perbaikan kipas.'],
            ['kode' => 'K04', 'nama_kerusakan' => 'Performa', 'deskripsi' => 'Penurunan performa laptop yang menyebabkan laptop terasa lambat, sering lag, atau program sering crash.', 'solusi' => 'Lakukan pembersihan file temporary dan uninstall program yang tidak perlu. Upgrade RAM ke kapasitas yang lebih besar. Pertimbangkan untuk mengganti HDD ke SSD untuk meningkatkan kecepatan baca/tulis data.'],
            ['kode' => 'K05', 'nama_kerusakan' => 'Baterai', 'deskripsi' => 'Kerusakan pada baterai laptop yang menyebabkan baterai cepat habis, tidak dapat diisi, atau menggembung.', 'solusi' => 'Jika baterai menggembung segera hentikan penggunaan dan bawa ke servis. Kalibrasi ulang baterai secara berkala. Jika baterai sudah tidak dapat menyimpan daya dengan baik, lakukan penggantian baterai baru.'],
            ['kode' => 'K06', 'nama_kerusakan' => 'Touchpad', 'deskripsi' => 'Kerusakan pada touchpad laptop yang menyebabkan kursor tidak dapat digerakkan, bergerak sendiri, atau bergerak tidak normal.', 'solusi' => 'Periksa pengaturan touchpad di sistem operasi. Bersihkan permukaan touchpad dari kotoran atau minyak. Jika masih bermasalah, bawa ke servis untuk pemeriksaan hardware touchpad.'],
            ['kode' => 'K07', 'nama_kerusakan' => 'Sistem Operasi', 'deskripsi' => 'Kerusakan pada sistem operasi Windows yang menyebabkan error, BSOD, atau terinfeksi virus dan malware.', 'solusi' => 'Lakukan scan antivirus secara berkala. Jalankan system restore ke titik pemulihan sebelumnya. Backup data penting dan lakukan instalasi ulang sistem operasi jika diperlukan.'],
            ['kode' => 'K08', 'nama_kerusakan' => 'Speaker', 'deskripsi' => 'Kerusakan pada speaker laptop yang menyebabkan suara tidak keluar, pelan, pecah, atau hanya satu sisi yang berbunyi.', 'solusi' => 'Periksa pengaturan volume dan pastikan tidak dalam mode mute. Update driver audio. Jika speaker tetap tidak berfungsi, kemungkinan hardware speaker mengalami kerusakan dan perlu diganti di tempat servis.'],
        ];

        foreach ($kerusakanData as $data) {
            Kerusakan::create($data);
        }

        $gejalaData = [
            ['kode' => 'G01', 'nama_gejala' => 'Muncul garis-garis pada layar', 'cf_pakar' => 0.75],
            ['kode' => 'G02', 'nama_gejala' => 'Muncul bintik-bintik kecil berwarna', 'cf_pakar' => 0.75],
            ['kode' => 'G03', 'nama_gejala' => 'Terlihat redup dan tidak secerah biasanya', 'cf_pakar' => 0.50],
            ['kode' => 'G04', 'nama_gejala' => 'Layar berkedip', 'cf_pakar' => 0.50],
            ['kode' => 'G05', 'nama_gejala' => 'Tombol keyboard terasa lengket dan sulit ditekan', 'cf_pakar' => 0.75],
            ['kode' => 'G06', 'nama_gejala' => 'Tombol keyboard tidak merespons saat ditekan', 'cf_pakar' => 1.00],
            ['kode' => 'G07', 'nama_gejala' => 'Muncul karakter ganda saat mengetik', 'cf_pakar' => 0.75],
            ['kode' => 'G08', 'nama_gejala' => 'Performa laptop menurun drastis', 'cf_pakar' => 0.30],
            ['kode' => 'G09', 'nama_gejala' => 'Baterai laptop cepat habis', 'cf_pakar' => 0.50],
            ['kode' => 'G10', 'nama_gejala' => 'Laptop mati secara tiba-tiba', 'cf_pakar' => 1.00],
            ['kode' => 'G11', 'nama_gejala' => 'Bagian bawah laptop terasa panas', 'cf_pakar' => 0.77],
            ['kode' => 'G12', 'nama_gejala' => 'Terasa lambat dan tidak responsif', 'cf_pakar' => 0.55],
            ['kode' => 'G13', 'nama_gejala' => 'Sering mengalami lag saat digunakan', 'cf_pakar' => 0.57],
            ['kode' => 'G14', 'nama_gejala' => 'Program sering crash atau error', 'cf_pakar' => 0.55],
            ['kode' => 'G15', 'nama_gejala' => 'Sering restart atau mati sendiri', 'cf_pakar' => 0.75],
            ['kode' => 'G16', 'nama_gejala' => 'Membutuhkan waktu lama untuk booting atau shutdown', 'cf_pakar' => 0.77],
            ['kode' => 'G17', 'nama_gejala' => 'Tidak dapat dihidupkan tanpa charger', 'cf_pakar' => 0.77],
            ['kode' => 'G18', 'nama_gejala' => 'Baterai terlihat menggembung', 'cf_pakar' => 0.95],
            ['kode' => 'G19', 'nama_gejala' => 'Baterai terasa panas saat diisi daya', 'cf_pakar' => 0.75],
            ['kode' => 'G20', 'nama_gejala' => 'Indikator baterai tidak sesuai kondisi sebenarnya', 'cf_pakar' => 0.50],
            ['kode' => 'G21', 'nama_gejala' => 'Touchpad tidak dapat digerakkan', 'cf_pakar' => 0.40],
            ['kode' => 'G22', 'nama_gejala' => 'Kursor bergerak sendiri', 'cf_pakar' => 0.77],
            ['kode' => 'G23', 'nama_gejala' => 'Touchpad bergerak liar', 'cf_pakar' => 0.75],
            ['kode' => 'G24', 'nama_gejala' => 'Windows sering error', 'cf_pakar' => 0.50],
            ['kode' => 'G25', 'nama_gejala' => 'Blue Screen Of Death (BSOD)', 'cf_pakar' => 1.00],
            ['kode' => 'G26', 'nama_gejala' => 'Terinfeksi virus atau malware', 'cf_pakar' => 0.75],
            ['kode' => 'G27', 'nama_gejala' => 'Muncul pop-up error acak', 'cf_pakar' => 0.50],
            ['kode' => 'G28', 'nama_gejala' => 'Tidak mengeluarkan suara sama sekali', 'cf_pakar' => 0.50],
            ['kode' => 'G29', 'nama_gejala' => 'Suara sangat pelan', 'cf_pakar' => 1.00],
            ['kode' => 'G30', 'nama_gejala' => 'Suara pecah atau tidak jernih', 'cf_pakar' => 1.00],
            ['kode' => 'G31', 'nama_gejala' => 'Hanya satu speaker yang berbunyi', 'cf_pakar' => 0.75],
        ];

        foreach ($gejalaData as $data) {
            Gejala::create($data);
        }

        $basisPengetahuan = [
            ['kode_kerusakan' => 'K01', 'kode_gejala' => ['G01', 'G02', 'G03', 'G04']],
            ['kode_kerusakan' => 'K02', 'kode_gejala' => ['G05', 'G06', 'G07']],
            ['kode_kerusakan' => 'K03', 'kode_gejala' => ['G08', 'G09', 'G10', 'G11']],
            ['kode_kerusakan' => 'K04', 'kode_gejala' => ['G12', 'G13', 'G14', 'G15', 'G16']],
            ['kode_kerusakan' => 'K05', 'kode_gejala' => ['G17', 'G18', 'G19', 'G20']],
            ['kode_kerusakan' => 'K06', 'kode_gejala' => ['G21', 'G22', 'G23']],
            ['kode_kerusakan' => 'K07', 'kode_gejala' => ['G24', 'G25', 'G26', 'G27']],
            ['kode_kerusakan' => 'K08', 'kode_gejala' => ['G28', 'G29', 'G30', 'G31']],
        ];

        foreach ($basisPengetahuan as $bp) {
            $kerusakan = Kerusakan::where('kode', $bp['kode_kerusakan'])->first();
            foreach ($bp['kode_gejala'] as $kg) {
                $gejala = Gejala::where('kode', $kg)->first();
                if ($kerusakan && $gejala) {
                    BasisPengetahuan::create([
                        'kerusakan_id' => $kerusakan->id,
                        'gejala_id' => $gejala->id,
                    ]);
                }
            }
        }
    }
}
