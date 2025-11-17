<?php
include 'includes/header.php';

$stats = getStatistics();
$top3 = getTop3Smartphones();
?>

<!-- Welcome Banner -->
<div class="rounded-lg bg-gradient-to-r from-rose-500 to-pink-500 p-8 text-white shadow-lg mb-6">
    <h2 class="text-3xl font-bold mb-2">Selamat Datang di Sistem SPK TOPSIS</h2>
    <p class="text-rose-100 text-lg">Sistem Pendukung Keputusan untuk Pemilihan Smartphone Terbaik menggunakan Metode TOPSIS</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <!-- Total Kriteria -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-rose-100 rounded-md p-3">
                        <svg class="h-8 w-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Kriteria</dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-semibold text-gray-900"><?= $stats['criteria'] ?></div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="criteria.php" class="text-sm font-medium text-rose-600 hover:text-rose-500">
                    Lihat Detail →
                </a>
            </div>
        </div>
    </div>

    <!-- Total Alternatif -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-green-100 rounded-md p-3">
                        <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Alternatif</dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-semibold text-gray-900"><?= $stats['alternatives'] ?></div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="alternatives.php" class="text-sm font-medium text-green-600 hover:text-green-500">
                    Lihat Detail →
                </a>
            </div>
        </div>
    </div>

    <!-- Total Penilaian -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-purple-100 rounded-md p-3">
                        <svg class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Penilaian</dt>
                        <dd class="flex items-baseline">
                            <div class="text-3xl font-semibold text-gray-900"><?= $stats['ratings'] ?></div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="ratings.php" class="text-sm font-medium text-purple-600 hover:text-purple-500">
                    Lihat Detail →
                </a>
            </div>
        </div>
    </div>

    <!-- Status Perhitungan -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="<?= $stats['calculated'] ? 'bg-green-100' : 'bg-yellow-100' ?> rounded-md p-3">
                        <svg class="h-8 w-8 <?= $stats['calculated'] ? 'text-green-600' : 'text-yellow-600' ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Status Perhitungan</dt>
                        <dd class="flex items-baseline">
                            <div class="text-xl font-semibold text-gray-900">
                                <?= $stats['calculated'] ? 'Tersedia' : 'Belum Ada' ?>
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <?php if ($stats['calculated']): ?>
                    <a href="results.php" class="text-sm font-medium text-green-600 hover:text-green-500">
                        Lihat Hasil →
                    </a>
                <?php else: ?>
                    <a href="calculate.php" class="text-sm font-medium text-yellow-600 hover:text-yellow-500">
                        Hitung TOPSIS →
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Top 3 Smartphones -->
<?php if (!empty($top3)): ?>
<div class="bg-white shadow-sm rounded-lg p-6 mb-8">
    <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
        <svg class="w-6 h-6 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        Top 3 Smartphone Terbaik
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($top3 as $smartphone): ?>
            <div class="border-2 <?= $smartphone['ranking'] == 1 ? 'border-yellow-400 bg-yellow-50' : 'border-gray-200 bg-white' ?> rounded-lg p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <?= formatRanking($smartphone['ranking']) ?>
                    <span class="text-xs text-gray-500"><?= $smartphone['code'] ?></span>
                </div>
                <h4 class="text-lg font-bold text-gray-900 mb-2"><?= htmlspecialchars($smartphone['name']) ?></h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nilai Preferensi:</span>
                        <span class="font-semibold text-rose-600"><?= formatNumber($smartphone['preference_value']) ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-6 text-center">
        <a href="results.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-rose-600 hover:bg-rose-700">
            Lihat Semua Hasil
            <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="bg-white shadow-sm rounded-lg p-6">
    <h3 class="text-xl font-semibold text-gray-900 mb-6">Aksi Cepat</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="criteria.php?action=add" class="flex items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-rose-500 hover:bg-rose-50 transition-all group">
            <div class="bg-rose-100 rounded-lg p-3 group-hover:bg-rose-200">
                <svg class="w-6 h-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <span class="ml-3 text-sm font-medium text-gray-900">Tambah Kriteria</span>
        </a>

        <a href="alternatives.php?action=add" class="flex items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all group">
            <div class="bg-green-100 rounded-lg p-3 group-hover:bg-green-200">
                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <span class="ml-3 text-sm font-medium text-gray-900">Tambah Alternatif</span>
        </a>

        <a href="ratings.php?action=add" class="flex items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-all group">
            <div class="bg-purple-100 rounded-lg p-3 group-hover:bg-purple-200">
                <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <span class="ml-3 text-sm font-medium text-gray-900">Input Penilaian</span>
        </a>

        <a href="calculate.php" class="flex items-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-all group">
            <div class="bg-orange-100 rounded-lg p-3 group-hover:bg-orange-200">
                <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="ml-3 text-sm font-medium text-gray-900">Hitung TOPSIS</span>
        </a>
    </div>
</div>

<!-- About TOPSIS Method -->
<div class="mt-8 bg-white shadow-sm rounded-lg p-6">
    <h3 class="text-xl font-semibold text-gray-900 mb-4">Tentang Metode TOPSIS</h3>
    <div class="prose text-gray-600">
        <p class="mb-3">
            <strong>TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</strong> adalah metode
            pengambilan keputusan multikriteria yang dikembangkan oleh Yoon dan Hwang pada tahun 1981.
        </p>
        <p class="mb-3">
            Metode ini bekerja berdasarkan konsep bahwa alternatif terbaik adalah yang memiliki:
        </p>
        <ul class="list-disc list-inside space-y-1 ml-4 mb-3">
            <li>Jarak <strong>terdekat</strong> dengan solusi ideal positif</li>
            <li>Jarak <strong>terjauh</strong> dari solusi ideal negatif</li>
        </ul>
        <p>
            Kelebihan TOPSIS: sederhana, mudah dipahami, efisien secara komputasi, dan dapat mengukur
            kinerja relatif dari alternatif keputusan dalam bentuk matematis yang sederhana.
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
