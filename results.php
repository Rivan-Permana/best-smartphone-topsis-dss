<?php
include 'includes/header.php';
require_once 'classes/topsis.php';

$topsis = new TOPSIS();
$results = $topsis->getResults();
?>

<div class="space-y-8">
    <?php if (empty($results)): ?>
        <!-- No Results -->
        <div class="bg-white shadow-md rounded-xl p-12 text-center border border-gray-200">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Hasil Perhitungan</h3>
            <p class="text-gray-500 mb-6">Silakan jalankan perhitungan TOPSIS terlebih dahulu untuk melihat hasil.</p>
            <a href="calculate.php"
               class="inline-flex items-center px-6 py-3 bg-rose-600 text-white rounded-lg hover:bg-rose-700 shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Hitung TOPSIS
            </a>
        </div>
    <?php else: ?>
        <!-- Top 3 Winners Banner -->
        <div class="bg-gradient-to-br from-yellow-50 via-orange-50 to-amber-50 border-2 border-yellow-300 rounded-xl overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-yellow-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <h2 class="text-3xl font-bold text-gray-900">Top 3 Smartphone Terbaik</h2>
                </div>

                <!-- Podium Cards - Side by Side -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Rank #2 -->
                    <?php if (isset($results[1])): $smartphone = $results[1]; ?>
                    <div class="bg-white border-2 border-yellow-400 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all">
                        <div class="bg-gradient-to-r from-gray-100 to-gray-200 p-4 text-center border-b-2 border-yellow-400">
                            <div class="text-5xl mb-2">🥈</div>
                            <div class="text-2xl font-bold text-gray-700">Rank #2</div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 text-center mb-3 min-h-[3rem] flex items-center justify-center">
                                <?= htmlspecialchars($smartphone['name']) ?>
                            </h3>
                            <div class="space-y-2">
                                <div class="bg-gray-50 rounded-lg p-2 text-center">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Kode</div>
                                    <div class="text-base font-bold text-gray-900"><?= htmlspecialchars($smartphone['code']) ?></div>
                                </div>
                                <div class="bg-rose-50 rounded-lg p-2 text-center border border-rose-200">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Nilai Preferensi</div>
                                    <div class="text-2xl font-bold text-rose-600"><?= formatNumber($smartphone['preference_value']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-px bg-gray-300 border-t border-gray-300">
                            <div class="bg-white p-2 text-center">
                                <div class="text-xs text-gray-500 font-medium">D+</div>
                                <div class="text-sm font-semibold text-gray-700"><?= formatNumber($smartphone['positive_distance'], 4) ?></div>
                            </div>
                            <div class="bg-white p-2 text-center">
                                <div class="text-xs text-gray-500 font-medium">D-</div>
                                <div class="text-sm font-semibold text-gray-700"><?= formatNumber($smartphone['negative_distance'], 4) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Rank #1 (Larger) -->
                    <?php if (isset($results[0])): $smartphone = $results[0]; ?>
                    <div class="bg-white border-4 border-yellow-500 rounded-xl overflow-hidden shadow-2xl transform hover:scale-105 transition-all">
                        <div class="bg-gradient-to-r from-yellow-200 to-amber-200 p-4 text-center border-b-4 border-yellow-500">
                            <div class="text-6xl mb-2 animate-bounce">🏆</div>
                            <div class="text-3xl font-bold text-yellow-800">Rank #1</div>
                            <div class="text-sm font-semibold text-yellow-700 mt-1">PEMENANG</div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-bold text-gray-900 text-center mb-3 min-h-[3rem] flex items-center justify-center">
                                <?= htmlspecialchars($smartphone['name']) ?>
                            </h3>
                            <div class="space-y-2">
                                <div class="bg-yellow-50 rounded-lg p-2 text-center border border-yellow-200">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Kode</div>
                                    <div class="text-lg font-bold text-gray-900"><?= htmlspecialchars($smartphone['code']) ?></div>
                                </div>
                                <div class="bg-rose-50 rounded-lg p-3 text-center border-2 border-rose-300">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Nilai Preferensi</div>
                                    <div class="text-3xl font-bold text-rose-600"><?= formatNumber($smartphone['preference_value']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-px bg-gray-300 border-t-2 border-gray-300">
                            <div class="bg-white p-3 text-center">
                                <div class="text-xs text-gray-500 font-semibold">D+</div>
                                <div class="text-base font-bold text-gray-700"><?= formatNumber($smartphone['positive_distance'], 4) ?></div>
                            </div>
                            <div class="bg-white p-3 text-center">
                                <div class="text-xs text-gray-500 font-semibold">D-</div>
                                <div class="text-base font-bold text-gray-700"><?= formatNumber($smartphone['negative_distance'], 4) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Rank #3 -->
                    <?php if (isset($results[2])): $smartphone = $results[2]; ?>
                    <div class="bg-white border-2 border-orange-400 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all">
                        <div class="bg-gradient-to-r from-orange-100 to-amber-100 p-4 text-center border-b-2 border-orange-400">
                            <div class="text-5xl mb-2">🥉</div>
                            <div class="text-2xl font-bold text-orange-700">Rank #3</div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 text-center mb-3 min-h-[3rem] flex items-center justify-center">
                                <?= htmlspecialchars($smartphone['name']) ?>
                            </h3>
                            <div class="space-y-2">
                                <div class="bg-gray-50 rounded-lg p-2 text-center">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Kode</div>
                                    <div class="text-base font-bold text-gray-900"><?= htmlspecialchars($smartphone['code']) ?></div>
                                </div>
                                <div class="bg-rose-50 rounded-lg p-2 text-center border border-rose-200">
                                    <div class="text-xs text-gray-500 uppercase font-semibold">Nilai Preferensi</div>
                                    <div class="text-2xl font-bold text-rose-600"><?= formatNumber($smartphone['preference_value']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-px bg-gray-300 border-t border-gray-300">
                            <div class="bg-white p-2 text-center">
                                <div class="text-xs text-gray-500 font-medium">D+</div>
                                <div class="text-sm font-semibold text-gray-700"><?= formatNumber($smartphone['positive_distance'], 4) ?></div>
                            </div>
                            <div class="bg-white p-2 text-center">
                                <div class="text-xs text-gray-500 font-medium">D-</div>
                                <div class="text-sm font-semibold text-gray-700"><?= formatNumber($smartphone['negative_distance'], 4) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Complete Results Table -->
        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Hasil Lengkap Perhitungan TOPSIS</h3>
                <p class="text-sm text-gray-600 mt-1">Peringkat semua smartphone berdasarkan nilai preferensi</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300">
                                Ranking
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300">
                                Kode
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300">
                                Nama Smartphone
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300">
                                D+<br>
                                <span class="text-xs font-normal text-gray-500 normal-case">Jarak ke Ideal Positif</span>
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300">
                                D-<br>
                                <span class="text-xs font-normal text-gray-500 normal-case">Jarak ke Ideal Negatif</span>
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Nilai Preferensi (V)
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($results as $result): ?>
                            <tr class="<?= $result['ranking'] <= 3 ? 'bg-yellow-50' : '' ?> hover:bg-rose-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-center border-r border-gray-100">
                                    <?= formatRanking($result['ranking']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100">
                                    <span class="inline-block px-3 py-1 text-sm font-bold text-gray-900 bg-rose-100 rounded-lg"><?= htmlspecialchars($result['code']) ?></span>
                                </td>
                                <td class="px-6 py-4 border-r border-gray-100">
                                    <div class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($result['name']) ?></div>
                                    <?php if ($result['description']): ?>
                                        <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($result['description']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center border-r border-gray-100">
                                    <span class="text-sm font-semibold text-gray-700"><?= formatNumber($result['positive_distance'], 6) ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center border-r border-gray-100">
                                    <span class="text-sm font-semibold text-gray-700"><?= formatNumber($result['negative_distance'], 6) ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-base font-bold text-rose-600"><?= formatNumber($result['preference_value'], 6) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Visualization Chart -->
        <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
            <h3 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Visualisasi Nilai Preferensi</h3>
            <div class="space-y-4">
                <?php
                $maxValue = max(array_column($results, 'preference_value'));
                foreach ($results as $result):
                    $percentage = ($result['preference_value'] / $maxValue) * 100;
                    $barColor = $result['ranking'] == 1 ? 'bg-gradient-to-r from-yellow-400 to-yellow-500' :
                               ($result['ranking'] == 2 ? 'bg-gradient-to-r from-gray-400 to-gray-500' :
                               ($result['ranking'] == 3 ? 'bg-gradient-to-r from-orange-400 to-orange-500' :
                               'bg-gradient-to-r from-rose-400 to-rose-500'));
                ?>
                    <div class="group">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <?= formatRanking($result['ranking']) ?>
                                <span class="text-sm font-semibold text-gray-700">
                                    <?= htmlspecialchars($result['code']) ?>
                                </span>
                                <span class="text-sm text-gray-600">-</span>
                                <span class="text-sm text-gray-900">
                                    <?= htmlspecialchars($result['name']) ?>
                                </span>
                            </div>
                            <span class="text-sm font-bold text-rose-600 ml-4"><?= formatNumber($result['preference_value']) ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden shadow-inner">
                            <div class="<?= $barColor ?> h-4 rounded-full transition-all duration-700 ease-out group-hover:opacity-90 flex items-center justify-end pr-2"
                                 style="width: <?= $percentage ?>%">
                                <span class="text-xs text-white font-semibold"><?= number_format($percentage, 1) ?>%</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="calculate.php"
               class="flex-1 inline-flex items-center justify-center px-6 py-3 border-2 border-rose-600 text-rose-600 font-semibold rounded-lg hover:bg-rose-50 transition-all duration-300 shadow-sm hover:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Hitung Ulang
            </a>

            <button onclick="window.print()"
                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-all duration-300 shadow-sm hover:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Hasil
            </button>
        </div>
    <?php endif; ?>
</div>

<style>
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.animate-bounce {
    animation: bounce 2s infinite;
}

@media print {
    .lg\:pl-72 {
        padding-left: 0 !important;
    }
    nav, header, .no-print, button, a[href*="calculate"] {
        display: none !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
