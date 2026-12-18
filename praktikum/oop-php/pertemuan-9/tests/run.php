<?php

declare(strict_types=1);

use App\Application\Controller\TagihanController;
use App\Application\Service\KrsEngineService;
use App\Core\Psr4Autoloader;
use App\Domain\Model\{Mahasiswa, MataKuliah};
use App\Infrastructure\Persistence\InMemoryMahasiswaRepository;

use function App\Helper\formatRupiah;
use const App\Helper\MAX_SKS_SEMESTER;

/** @var Psr4Autoloader $loader */
$loader = require __DIR__ . '/../src/autoload.php';

$lulus = 0;
$gagal = 0;

function check(string $label, bool $kondisi): void
{
    global $lulus, $gagal;

    if ($kondisi) {
        $lulus++;
        echo "  PASS  {$label}\n";
        return;
    }

    $gagal++;
    echo "  FAIL  {$label}\n";
}

function expectException(string $label, string $expectedClass, callable $aksi): void
{
    try {
        $aksi();
        check($label, false);
    } catch (Throwable $e) {
        check($label, $e instanceof $expectedClass);
    }
}

echo "PRAKTIKUM 9 — TES NAMESPACE & PSR-4 AUTOLOADING\n";
echo str_repeat('=', 58), "\n";

echo "\n1. Psr4Autoloader & Lazy Loading\n";
check(
    'resolveFile() memetakan App\\Domain\\Model\\Mahasiswa',
    str_ends_with((string) $loader->resolveFile(Mahasiswa::class), 'src/Domain/Model/Mahasiswa.php'),
);
check(
    'resolveFile() memetakan multi-prefix Payment\\Invoice',
    str_ends_with((string) $loader->resolveFile(\Payment\Invoice::class), 'packages/payment/src/Invoice.php'),
);
check(
    'resolveFile() memetakan multi-prefix Accounting\\Invoice',
    str_ends_with((string) $loader->resolveFile(\Accounting\Invoice::class), 'packages/accounting/src/Invoice.php'),
);
check(
    'resolveFile() mengembalikan null untuk prefix tidak terdaftar',
    $loader->resolveFile('VendorLain\\TidakAda\\Kelas') === null,
);
check(
    'mapPath() memetakan simulasi App\\Core\\Database\\Connection',
    str_ends_with((string) $loader->mapPath('App\\Core\\Database\\Connection'), 'src/Core/Database/Connection.php'),
);
check(
    'lazy loading: KrsEngineService belum dimuat sebelum dipakai',
    !class_exists(KrsEngineService::class, false),
);

$classmap = $loader->buildClassmap();
check('buildClassmap() mengindeks minimal 10 class', count($classmap) >= 10);
check('classmap berisi App\\Application\\Service\\KrsEngineService', isset($classmap[KrsEngineService::class]));
check('classmap berisi Payment\\Transaction', isset($classmap[\Payment\Transaction::class]));

echo "\n2. Isolasi Name Collision & Aliasing (use / as)\n";
$mhsDemo = new Mahasiswa('240101', 'Cut Meurah Intan', 3.92);
$controller = new TagihanController();
$hasilTagihan = $controller->prosesPembayaranUkt($mhsDemo, 'UKT-01', 2_500_000.0);

check('Payment\\Invoice dan Accounting\\Invoice memiliki FQCN berbeda', $hasilTagihan['payment_class'] !== $hasilTagihan['accounting_class']);
check('Payment\\Invoice FQCN tepat', $hasilTagihan['payment_class'] === 'Payment\\Invoice');
check('Accounting\\Invoice FQCN tepat', $hasilTagihan['accounting_class'] === 'Accounting\\Invoice');
check('formatRupiah() dari App\\Helper bekerja', formatRupiah(2_500_000.0) === 'Rp 2.500.000');
check('konstanta MAX_SKS_SEMESTER = 24', MAX_SKS_SEMESTER === 24);
check(
    'Payment\\Invoice tercatat di log lazy-load setelah instansiasi',
    in_array(\Payment\Invoice::class, array_column($loader->getLoadedLog(), 'class'), true),
);

echo "\n3. Arsitektur Multi-Tier & KrsEngineService\n";
$repo = new InMemoryMahasiswaRepository();
$repo->simpan($mhsDemo);
$repo->simpan(new Mahasiswa('240102', 'Teuku Rayhan', 3.10));
$repo->simpan(new Mahasiswa('240103', 'Siti Nurhaliza', 2.75));
$repo->simpan(new Mahasiswa('240104', 'Muhammad Fajar', 2.20));

$service = new KrsEngineService($repo);
check('KrsEngineService dimuat otomatis oleh Psr4Autoloader', class_exists(KrsEngineService::class, false));
check('IPK 3.92 mendapat batas 24 SKS', $service->hitungMaksimalSks($mhsDemo) === 24);
check('IPK 3.10 mendapat batas 22 SKS', $service->hitungMaksimalSks($repo->cariBerdasarkanNim('240102')) === 22);
check('IPK 2.75 mendapat batas 20 SKS', $service->hitungMaksimalSks($repo->cariBerdasarkanNim('240103')) === 20);
check('IPK 2.20 mendapat batas 18 SKS', $service->hitungMaksimalSks($repo->cariBerdasarkanNim('240104')) === 18);

$krsSukses = $service->daftarkanKrs(
    '240101',
    new MataKuliah('IFR214', 'OOP PHP', 3),
    new MataKuliah('IFR215', 'Basis Data', 3),
);
check('daftarkanKrs() menghitung total 6 SKS', $krsSukses['total_sks'] === 6);

expectException(
    'daftarkanKrs() menolak SKS melebihi kuota (DomainException)',
    DomainException::class,
    static fn () => $service->daftarkanKrs(
        '240104',
        new MataKuliah('MK1', 'A', 6),
        new MataKuliah('MK2', 'B', 6),
        new MataKuliah('MK3', 'C', 6),
        new MataKuliah('MK4', 'D', 3),
    ),
);
expectException(
    'daftarkanKrs() menolak NIM tidak ditemukan (RuntimeException)',
    RuntimeException::class,
    static fn () => $service->daftarkanKrs('999999', new MataKuliah('IFR214', 'OOP PHP', 3)),
);
expectException(
    'Mahasiswa menolak IPK > 4.00 (InvalidArgumentException)',
    InvalidArgumentException::class,
    static fn () => new Mahasiswa('X', 'Tidak Valid', 4.5),
);
expectException(
    'MataKuliah menolak SKS > 6 (InvalidArgumentException)',
    InvalidArgumentException::class,
    static fn () => new MataKuliah('X', 'Terlalu Besar', 8),
);

echo "\n", str_repeat('-', 58), "\n";
echo "HASIL: {$lulus} lulus, {$gagal} gagal\n";

exit($gagal === 0 ? 0 : 1);
