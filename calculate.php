<?php
include 'includes/header.php';
require_once 'classes/topsis.php';

$topsis = new TOPSIS();
$calculated = false;
$result = null;
$details = null;

// Handle calculation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $result = $topsis->calculate();
    if ($result['success']) {
        $calculated = true;
        $details = $topsis->getCalculationDetails();
    }
}

// Get existing results if any
$existingResults = $topsis->getResults();
?>

<div class="space-y-6">
    <!-- Info Card -->
    <div class="bg-gradient-to-r from-blue-50 to-rose-50 border-l-4 border-rose-500 p-6 rounded-lg">
        <div class="flex items-start">
            <svg class="h-6 w-6 text-rose-500 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-rose-800">Tentang Perhitungan TOPSIS</h3>
                <div class="mt-2 text-sm text-rose-700">
                    <p class="mb-2">Metode TOPSIS akan melakukan 5 langkah perhitungan:</p>
                    <ol class="list-decimal list-inside space-y-1 ml-2">
                        <li>Membuat matriks keputusan ternormalisasi (Normalisasi Euclidean)</li>
                        <li>Membuat matriks keputusan yang ternormalisasi terbobot</li>
                        <li>Menentukan solusi ideal positif dan negatif</li>
                        <li>Menghitung jarak setiap alternatif ke solusi ideal</li>
                        <li>Menghitung nilai preferensi dan ranking</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Calculation Form -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Hitung TOPSIS</h3>

        <?php if (!empty($existingResults)): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                <div class="flex">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Hasil perhitungan sebelumnya sudah ada. Menghitung ulang akan menimpa hasil yang ada.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menjalankan perhitungan TOPSIS?');">
            <button type="submit" name="calculate"
                    class="w-full sm:w-auto px-6 py-3 bg-rose-600 text-white rounded-md hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Jalankan Perhitungan TOPSIS
            </button>
        </form>
    </div>

    <!-- Results -->
    <?php if ($calculated && $result['success']): ?>
        <div class="bg-green-50 border-l-4 border-green-400 p-6 rounded-lg">
            <div class="flex">
                <svg class="h-6 w-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-green-800">Perhitungan Berhasil!</h3>
                    <p class="text-sm text-green-700 mt-1"><?= $result['message'] ?></p>
                    <a href="results.php" class="inline-flex items-center mt-3 text-sm font-medium text-green-700 hover:text-green-800">
                        Lihat Hasil & Ranking
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Calculation Details -->
        <?php if ($details): ?>
            <!-- Step 1: Original Matrix -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Langkah 1: Matriks Keputusan Awal</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 border-r">Alternatif</th>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <th class="px-4 py-2 text-center font-medium text-gray-500 border-r"><?= htmlspecialchars($crit['code']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($details['alternatives'] as $alt): ?>
                                <tr>
                                    <td class="px-4 py-2 font-medium border-r"><?= htmlspecialchars($alt['code']) ?></td>
                                    <?php foreach ($details['criteria'] as $crit): ?>
                                        <td class="px-4 py-2 text-center border-r">
                                            <?= formatNumber($details['ratings'][$alt['id']][$crit['id']] ?? 0, 2) ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 2: Normalized Matrix -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Langkah 2: Matriks Ternormalisasi (R)</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 border-r">Alternatif</th>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <th class="px-4 py-2 text-center font-medium text-gray-500 border-r"><?= htmlspecialchars($crit['code']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($details['alternatives'] as $alt): ?>
                                <tr>
                                    <td class="px-4 py-2 font-medium border-r"><?= htmlspecialchars($alt['code']) ?></td>
                                    <?php foreach ($details['criteria'] as $crit): ?>
                                        <td class="px-4 py-2 text-center border-r">
                                            <?= formatNumber($details['normalized'][$alt['id']][$crit['id']] ?? 0) ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 3: Weighted Matrix -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Langkah 3: Matriks Ternormalisasi Terbobot (Y)</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 border-r">Alternatif</th>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <th class="px-4 py-2 text-center font-medium text-gray-500 border-r">
                                        <?= htmlspecialchars($crit['code']) ?><br>
                                        <span class="text-xs font-normal text-gray-400">(w=<?= $crit['weight'] ?>)</span>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($details['alternatives'] as $alt): ?>
                                <tr>
                                    <td class="px-4 py-2 font-medium border-r"><?= htmlspecialchars($alt['code']) ?></td>
                                    <?php foreach ($details['criteria'] as $crit): ?>
                                        <td class="px-4 py-2 text-center border-r">
                                            <?= formatNumber($details['weighted'][$alt['id']][$crit['id']] ?? 0) ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 4: Ideal Solutions -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Langkah 4: Solusi Ideal Positif & Negatif</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 border-r">Solusi</th>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <th class="px-4 py-2 text-center font-medium text-gray-500 border-r">
                                        <?= htmlspecialchars($crit['code']) ?><br>
                                        <span class="text-xs font-normal text-gray-400">(<?= $crit['type'] ?>)</span>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="bg-green-50">
                                <td class="px-4 py-2 font-medium border-r">Y+ (Ideal Positif)</td>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <td class="px-4 py-2 text-center font-semibold text-green-700 border-r">
                                        <?= formatNumber($details['idealPositive'][$crit['id']] ?? 0) ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <tr class="bg-red-50">
                                <td class="px-4 py-2 font-medium border-r">Y- (Ideal Negatif)</td>
                                <?php foreach ($details['criteria'] as $crit): ?>
                                    <td class="px-4 py-2 text-center font-semibold text-red-700 border-r">
                                        <?= formatNumber($details['idealNegative'][$crit['id']] ?? 0) ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 5: Final Results -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Langkah 5: Hasil Akhir</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ranking</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Smartphone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">D+ (Jarak ke Ideal Positif)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">D- (Jarak ke Ideal Negatif)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Preferensi (V)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($result['results'] as $res): ?>
                                <tr class="<?= $res['ranking'] <= 3 ? 'bg-yellow-50' : '' ?> hover:bg-gray-50">
                                    <td class="px-6 py-4"><?= formatRanking($res['ranking']) ?></td>
                                    <td class="px-6 py-4 font-medium"><?= htmlspecialchars($res['alternative_code']) ?> - <?= htmlspecialchars($res['alternative_name']) ?></td>
                                    <td class="px-6 py-4"><?= formatNumber($res['positive_distance']) ?></td>
                                    <td class="px-6 py-4"><?= formatNumber($res['negative_distance']) ?></td>
                                    <td class="px-6 py-4 font-bold text-rose-600"><?= formatNumber($res['preference_value']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <a href="results.php"
                       class="inline-flex items-center px-6 py-3 bg-rose-600 text-white rounded-md hover:bg-rose-700">
                        Lihat Halaman Hasil Lengkap
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php elseif ($calculated && !$result['success']): ?>
        <div class="bg-red-50 border-l-4 border-red-400 p-6 rounded-lg">
            <div class="flex">
                <svg class="h-6 w-6 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-red-800">Perhitungan Gagal</h3>
                    <p class="text-sm text-red-700 mt-1"><?= $result['message'] ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
