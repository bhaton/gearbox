<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (1 Admin & 2 Customer) dengan email resmi
        $admin = User::create([
            'name' => 'Admin GEARBOX',
            'email' => 'admingearbox@gmail.com',
            'phone' => '081200000001',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $sultan = User::create([
            'name' => 'Sultan Abdul Fatah',
            'email' => 'sultanabdulfatah2005@gmail.com',
            'phone' => '081299998888',
            'password' => Hash::make('12345678'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $budi = User::create([
            'name' => 'Budi Pratama',
            'email' => 'budi@gmail.com',
            'phone' => '081377776666',
            'password' => Hash::make('12345678'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        // 2. Seed 5 Kategori
        $catMirrorless = Category::create([
            'name' => 'Kamera Mirrorless',
            'description' => 'Kamera mirrorless full-frame dan APS-C profesional untuk kebutuhan produksi foto dan video komersial.',
        ]);

        $catLensa = Category::create([
            'name' => 'Lensa',
            'description' => 'Lensa prime dan zoom premium berbagai focal length untuk hasil visual sinematik berkualitas tinggi.',
        ]);

        $catLighting = Category::create([
            'name' => 'Lighting & Studio',
            'description' => 'Lampu continuous LED video light, softbox, dan aksesoris pencahayaan studio komersial.',
        ]);

        $catAudio = Category::create([
            'name' => 'Audio & Wireless Mic',
            'description' => 'Mikrofon wireless clip-on, shotgun mic, dan perekam audio jernih untuk produksi video.',
        ]);

        $catTripod = Category::create([
            'name' => 'Tripod & Gimbal',
            'description' => 'Stabilizer kamera gimbal elektrik 3-axis dan tripod kokoh untuk stabilitas pengambilan gambar.',
        ]);

        $catLiveProd = Category::create([
            'name' => 'Monitor & Live Production',
            'description' => 'TV monitor standing, field monitor kamera, video switcher, dan teleprompter untuk produksi live dan studio.',
        ]);

        // 3. Seed 10 Peralatan Kamera & Event dengan Foto Produk Asli
        $eqSonyA7IV = Equipment::create([
            'category_id' => $catMirrorless->id,
            'name' => 'Sony A7 IV',
            'brand' => 'Sony',
            'daily_rate' => 350000,
            'image' => 'equipments/sony-a7iv.jpg',
            'specifications' => 'Sensor Full-Frame 33MP Exmor R BSI CMOS, Video 4K 60p 10-bit 4:2:2, Real-time Eye AF, 5-Axis In-Body Image Stabilization. Kelengkapan: Unit Body, 2x Baterai NP-FZ100, Charger, Sandisk Extreme Pro 128GB, Strap, Tas.',
            'stock' => 4,
        ]);

        $eqCanonR6 = Equipment::create([
            'category_id' => $catMirrorless->id,
            'name' => 'Canon EOS R6 Mark II',
            'brand' => 'Canon',
            'daily_rate' => 400000,
            'image' => 'equipments/canon-r6-mark2.jpg',
            'specifications' => 'Sensor Full-Frame 24.2MP CMOS, Video 6K oversampled 4K 60p, 40 fps electronic shutter, Dual Pixel CMOS AF II. Kelengkapan: Unit Body, 2x Baterai LP-E6NH, Dual Charger, SD Card V60 128GB, Strap, Tas.',
            'stock' => 3,
        ]);

        $eqFujiXS20 = Equipment::create([
            'category_id' => $catMirrorless->id,
            'name' => 'Fujifilm X-S20',
            'brand' => 'Fujifilm',
            'daily_rate' => 250000,
            'image' => 'equipments/fujifilm-xs20.jpg',
            'specifications' => 'Sensor APS-C 26.1MP X-Trans IV, Video 6.2K/30p, Open Gate 3:2, Dedicated Vlog mode, IBIS 7 stops. Kelengkapan: Unit Body, 2x Baterai NP-W235, Charger, SD Card 64GB, Strap, Tas.',
            'stock' => 5,
        ]);

        $eqCanonRP = Equipment::create([
            'category_id' => $catMirrorless->id,
            'name' => 'Canon EOS RP with lens 24-105mm',
            'brand' => 'Canon',
            'daily_rate' => 150000,
            'image' => 'equipments/canon-eos-rp.webp',
            'specifications' => 'Sensor Full-Frame CMOS 26.2MP, Prosesor DIGIC 8, Dual Pixel CMOS AF 4779 titik, EVF OLED 2.36 juta titik, Layar sentuh vari-angle 3.0 inci. Termasuk lensa Canon RF 24-105mm f/4-7.1 IS STM, 2x Baterai LP-E17, Charger, SD Card 64GB, dan Tas.',
            'stock' => 3,
        ]);

        $eqSonyA6400 = Equipment::create([
            'category_id' => $catMirrorless->id,
            'name' => 'Sony Alpha A6400 Kit 16-50mm',
            'brand' => 'Sony',
            'daily_rate' => 100000,
            'image' => 'equipments/sony-a6400.jpg',
            'specifications' => 'Sensor APS-C Exmor CMOS 24.2MP, Real-time Eye AF & Tracking tercepat 0.02 detik, Video 4K HDR (HLG), Layar flip 180 derajat ideal untuk vlog dan live stream. Termasuk Lensa Sony E 16-50mm f/3.5-5.6 PZ OSS, 2x Baterai NP-FW50, Charger, SD Card 64GB, dan Tas.',
            'stock' => 1,
        ]);

        $eqSigma2470 = Equipment::create([
            'category_id' => $catLensa->id,
            'name' => 'Sigma 24-70mm f/2.8 Art',
            'brand' => 'Sigma',
            'daily_rate' => 200000,
            'image' => 'equipments/sigma-24-70.jpg',
            'specifications' => 'Mount Sony E-Mount, Bukaan f/2.8 konstan, 11-blade rounded diaphragm, diameter filter 82mm. Kelengkapan: Unit Lensa, Hood, Front & Rear Cap, Lens Pouch.',
            'stock' => 4,
        ]);

        $eqSony85 = Equipment::create([
            'category_id' => $catLensa->id,
            'name' => 'Sony FE 85mm f/1.8',
            'brand' => 'Sony',
            'daily_rate' => 120000,
            'image' => 'equipments/sony-85mm.jpg',
            'specifications' => 'Mount Sony E-Mount Full-Frame, Prime portrait lens, Bukaan cepat f/1.8, Double Linear AF motor, bobot ringan 371g. Kelengkapan: Lensa, Lens Hood, Front & Rear Cap, Filter UV.',
            'stock' => 4,
        ]);

        $eqGodoxSL60W = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Godox SL60W + Softbox',
            'brand' => 'Godox',
            'daily_rate' => 100000,
            'image' => 'equipments/godox-sl60w.jpg',
            'specifications' => 'Daylight Continuous LED 60W 5600K, CRI 96+ TLCI 98, Bowens Mount. Kelengkapan: Unit Lampu SL60W, Kabel Power, Reflector Standard, Octabox 80cm + Grid, Light Stand 2.8m, Tas.',
            'stock' => 5,
        ]);

        $eqAmaran200x = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Aputure Amaran 200x S',
            'brand' => 'Aputure',
            'daily_rate' => 220000,
            'image' => 'equipments/aputure-200xs.jpg',
            'specifications' => 'Bi-color Point-Source LED 200W (2700K - 6500K), Ultra high color quality SSI D56 89+, Bowens Mount, Sidus Link App control. Kelengkapan: Lampu Amaran 200x S, Adaptor Power, Hyper Reflector, Light Stand Heavy Duty, Tas Original.',
            'stock' => 3,
        ]);

        $eqHollyland = Equipment::create([
            'category_id' => $catAudio->id,
            'name' => 'Hollyland Lark M2',
            'brand' => 'Hollyland',
            'daily_rate' => 130000,
            'image' => 'equipments/hollyland-lark-m2.jpg',
            'specifications' => 'Ultra lightweight 9g button transmitter, 48kHz/24bit Hi-Fi sound, Environmental Noise Cancellation (ENC), jangkauan hingga 300m, daya tahan baterai 40 jam dengan casing. Kelengkapan: 2x TX, 1x RX Camera Mount, Charging Case, Kabel TRS 3.5mm, 2x Windscreen magnetik, Pouch.',
            'stock' => 5,
        ]);

        $eqDJIRS3 = Equipment::create([
            'category_id' => $catTripod->id,
            'name' => 'DJI RS 3 Pro',
            'brand' => 'DJI',
            'daily_rate' => 250000,
            'image' => 'equipments/dji-rs3-pro.jpg',
            'specifications' => 'Kapasitas payload 4.5kg, Lengan sumbu serat karbon panjang, Automated Axis Locks, Layar sentuh OLED 1.8 inci, kompatibel LiDAR Focusing. Kelengkapan: Gimbal Unit, BG30 Grip, Quick Release Plate, Briefcase Handle, Kabel Kontrol Kamera, Hard Carrying Case.',
            'stock' => 3,
        ]);

        $eqManfrotto = Equipment::create([
            'category_id' => $catTripod->id,
            'name' => 'Manfrotto Befree Tripod',
            'brand' => 'Manfrotto',
            'daily_rate' => 80000,
            'image' => 'equipments/manfrotto-befree.jpg',
            'specifications' => 'Aluminium Travel Tripod dengan Ball Head 494, Kunci Q-Lock Travel Lever, Kapasitas beban hingga 9kg, Tinggi maksimal 151cm, Panjang lipat 40cm. Kelengkapan: Unit Tripod, Ball Head dengan Plat 200PL-PRO, Padded Carrying Bag.',
            'stock' => 5,
        ]);

        // 10 Peralatan Studio & Media Tambahan (Total 22 Unit)
        $eqSmartTV = Equipment::create([
            'category_id' => $catLiveProd->id,
            'name' => 'Smart TV Monitor 55 Inch + Standing Bracket Roda',
            'brand' => 'LG',
            'daily_rate' => 350000,
            'image' => 'equipments/tv-standing-bracket.jpg',
            'specifications' => 'Smart TV LED 55 Inch 4K UHD, Standing Bracket beroda dengan pengunci rem, termasuk kabel HDMI 10 meter dan kabel roll listrik.',
            'stock' => 4,
        ]);

        $eqGodoxLantern = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Godox Lantern Softbox CS-85D + Light Stand',
            'brand' => 'Godox',
            'daily_rate' => 65000,
            'image' => 'equipments/godox-lantern-softbox.jpg',
            'specifications' => 'Softbox lentera omnidirectional diameter 85cm Bowens Mount, cahaya menyebar lembut 270 derajat untuk studio podcast, termasuk Light Stand 2.8m.',
            'stock' => 6,
        ]);

        $eqAputureDome = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Aputure Light Dome II Softbox 90cm',
            'brand' => 'Aputure',
            'daily_rate' => 85000,
            'image' => 'equipments/aputure-light-dome.jpg',
            'specifications' => 'Parabolic softbox diameter 90cm dengan 16 rod baja, dual diffuser, honeycomb eggcrate grid 40 derajat, dan tas jinjing.',
            'stock' => 5,
        ]);

        $eqNanlite = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Nanlite PavoTube II 15X RGBWW (2-Light Kit)',
            'brand' => 'Nanlite',
            'daily_rate' => 190000,
            'image' => 'equipments/nanlite-pavotube.webp',
            'specifications' => 'Sepasang lampu tabung LED RGBWW panjang 60cm, CCT 2700K-12000K, baterai internal 2 jam, kontrol aplikasi NANLINK, termasuk clip & floor stand.',
            'stock' => 4,
        ]);

        $eqElgato = Equipment::create([
            'category_id' => $catLighting->id,
            'name' => 'Elgato Green Screen Collapsible Panel',
            'brand' => 'Elgato',
            'daily_rate' => 120000,
            'image' => 'equipments/elgato-greenscreen.jpg',
            'specifications' => 'Layar chroma key hijau anti-kusut ukuran 148 x 180 cm dengan rangka pneumatik X-frame yang dapat dilipat ringkas ke dalam hard case.',
            'stock' => 3,
        ]);

        $eqAtomos = Equipment::create([
            'category_id' => $catLiveProd->id,
            'name' => 'Atomos Ninja V 5-Inch 4K HDMI Monitor',
            'brand' => 'Atomos',
            'daily_rate' => 150000,
            'image' => 'equipments/atomos-ninja-v.jpg',
            'specifications' => 'Layar sentuh HDR 5.2 inci 1000 nits, perekam Apple ProRes via SSD, termasuk 2 baterai NP-F750, charger, sunhood, dan magic arm.',
            'stock' => 4,
        ]);

        $eqAtem = Equipment::create([
            'category_id' => $catLiveProd->id,
            'name' => 'Blackmagic ATEM Mini Pro ISO Switcher',
            'brand' => 'Blackmagic Design',
            'daily_rate' => 300000,
            'image' => 'equipments/atem-mini-pro.jpg',
            'specifications' => '4-Channel HDMI Live Production Switcher, direct streaming via Ethernet, rekaman multi-cam ISO ke USB disk, dan multiview output.',
            'stock' => 3,
        ]);

        $eqDesview = Equipment::create([
            'category_id' => $catLiveProd->id,
            'name' => 'Desview T12S Teleprompter 12 Inch',
            'brand' => 'Desview',
            'daily_rate' => 140000,
            'image' => 'equipments/desview-teleprompter.webp',
            'specifications' => 'Beam splitter glass 70/30 ukuran 12 inci untuk tablet/iPad hingga 12.9 inci, bodi aluminium, termasuk remote Bluetooth dan carrying case.',
            'stock' => 3,
        ]);

        $eqPodMic = Equipment::create([
            'category_id' => $catAudio->id,
            'name' => 'Rode PodMic Dynamic Broadcast Mic + Boom Arm',
            'brand' => 'Rode',
            'daily_rate' => 85000,
            'image' => 'equipments/rode-podmic.jpg',
            'specifications' => 'Mikrofon dinamis XLR khusus podcast dan siaran dengan internal pop filter, sudah termasuk meja scissor boom arm dan kabel XLR 3 meter.',
            'stock' => 5,
        ]);

        $eqZoomH6 = Equipment::create([
            'category_id' => $catAudio->id,
            'name' => 'Zoom H6 All-Black Handy Audio Recorder',
            'brand' => 'Zoom',
            'daily_rate' => 110000,
            'image' => 'equipments/zoom-h6.jpg',
            'specifications' => 'Perekam audio portabel 6-track dengan kapsul XYH-6, 4 input combo XLR/TRS dengan phantom power, termasuk SD Card 32GB dan deadcat windscreen.',
            'stock' => 4,
        ]);

        // 4. Seed 4 Riwayat Transaksi (Pending, Approved, Rejected, Returned)
        Rental::create([
            'user_id' => $sultan->id,
            'equipment_id' => $eqSonyA7IV->id,
            'rental_date' => Carbon::parse('2026-12-01'),
            'due_date' => Carbon::parse('2026-12-03'),
            'return_date' => null,
            'status' => 'pending',
        ]);

        Rental::create([
            'user_id' => $sultan->id,
            'equipment_id' => $eqSigma2470->id,
            'rental_date' => Carbon::parse('2026-11-30'),
            'due_date' => Carbon::parse('2026-12-02'),
            'return_date' => null,
            'status' => 'approved',
        ]);

        Rental::create([
            'user_id' => $budi->id,
            'equipment_id' => $eqDJIRS3->id,
            'rental_date' => Carbon::parse('2026-11-20'),
            'due_date' => Carbon::parse('2026-11-22'),
            'return_date' => null,
            'status' => 'rejected',
        ]);

        Rental::create([
            'user_id' => $budi->id,
            'equipment_id' => $eqHollyland->id,
            'rental_date' => Carbon::parse('2026-11-24'),
            'due_date' => Carbon::parse('2026-11-26'),
            'return_date' => Carbon::parse('2026-11-26'),
            'status' => 'returned',
        ]);
    }
}
