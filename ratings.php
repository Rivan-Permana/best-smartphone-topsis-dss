<?php
// Load dependencies BEFORE any output
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = Database::getInstance();
$action = $_GET['action'] ?? 'list';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_rating'])) {
        $alternative_id = intval($_POST['alternative_id']);
        $criteria_id = intval($_POST['criteria_id']);
        $value = floatval($_POST['value']);

        try {
            $exists = $db->fetchOne(
                "SELECT id FROM ratings WHERE alternative_id = ? AND criteria_id = ?",
                [$alternative_id, $criteria_id]
            );

            if ($exists) {
                $db->execute(
                    "UPDATE ratings SET value = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                    [$value, $exists['id']]
                );
            } else {
                $db->execute(
                    "INSERT INTO ratings (alternative_id, criteria_id, value) VALUES (?, ?, ?)",
                    [$alternative_id, $criteria_id, $value]
                );
            }

            redirect('ratings.php', 'Penilaian berhasil disimpan!', 'success');
            exit;
        } catch (Exception $e) {
            redirect('ratings.php', 'Gagal menyimpan penilaian: ' . $e->getMessage(), 'error');
            exit;
        }
    } elseif (isset($_POST['save_all'])) {
        try {
            $alternatives = $db->fetchAll("SELECT id FROM alternatives ORDER BY code");
            $criteria = $db->fetchAll("SELECT id FROM criteria ORDER BY code");

            foreach ($alternatives as $alt) {
                foreach ($criteria as $crit) {
                    $key = "rating_{$alt['id']}_{$crit['id']}";
                    if (isset($_POST[$key]) && $_POST[$key] !== '') {
                        $value = floatval($_POST[$key]);

                        $exists = $db->fetchOne(
                            "SELECT id FROM ratings WHERE alternative_id = ? AND criteria_id = ?",
                            [$alt['id'], $crit['id']]
                        );

                        if ($exists) {
                            $db->execute(
                                "UPDATE ratings SET value = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                                [$value, $exists['id']]
                            );
                        } else {
                            $db->execute(
                                "INSERT INTO ratings (alternative_id, criteria_id, value) VALUES (?, ?, ?)",
                                [$alt['id'], $crit['id'], $value]
                            );
                        }
                    }
                }
            }

            redirect('ratings.php', 'Semua penilaian berhasil disimpan!', 'success');
            exit;
        } catch (Exception $e) {
            redirect('ratings.php', 'Gagal menyimpan penilaian: ' . $e->getMessage(), 'error');
            exit;
        }
    }
}

// Handle delete
if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $db->execute("DELETE FROM ratings WHERE id = ?", [$id]);
        redirect('ratings.php', 'Penilaian berhasil dihapus!', 'success');
        exit;
    } catch (Exception $e) {
        redirect('ratings.php', 'Gagal menghapus penilaian: ' . $e->getMessage(), 'error');
        exit;
    }
}

include 'includes/header.php';

$alternatives = $db->fetchAll("SELECT * FROM alternatives ORDER BY code");
$criteria = $db->fetchAll("SELECT * FROM criteria ORDER BY code");

$ratingsData = $db->fetchAll(
    "SELECT r.*, a.code as alt_code, a.name as alt_name, c.code as crit_code, c.name as crit_name
     FROM ratings r
     JOIN alternatives a ON r.alternative_id = a.id
     JOIN criteria c ON r.criteria_id = c.id
     ORDER BY a.code, c.code"
);

$ratingsMatrix = [];
foreach ($ratingsData as $rating) {
    $ratingsMatrix[$rating['alternative_id']][$rating['criteria_id']] = $rating['value'];
}

$ratingsByAlternative = [];
foreach ($ratingsData as $rating) {
    if (!isset($ratingsByAlternative[$rating['alternative_id']])) {
        $ratingsByAlternative[$rating['alternative_id']] = [
            'code' => $rating['alt_code'],
            'name' => $rating['alt_name'],
            'ratings' => []
        ];
    }
    $ratingsByAlternative[$rating['alternative_id']]['ratings'][] = $rating;
}
?>

<!-- Tab Navigation -->
<div class="mb-6">
    <div class="border-b border-gray-200 bg-white rounded-t-lg shadow-sm">
        <nav class="-mb-px flex space-x-8 px-6">
            <a href="?view=matrix"
               class="<?= ($_GET['view'] ?? 'matrix') === 'matrix' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition-colors">
                📊 Matriks Penilaian
            </a>
            <a href="?view=individual"
               class="<?= ($_GET['view'] ?? 'matrix') === 'individual' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition-colors">
                ✏️ Input Individual
            </a>
            <a href="?view=list"
               class="<?= ($_GET['view'] ?? 'matrix') === 'list' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition-colors">
                📋 Daftar Lengkap
            </a>
        </nav>
    </div>
</div>

<?php if (($_GET['view'] ?? 'matrix') === 'matrix'): ?>
<!-- Matrix View -->
<div class="bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-rose-50 to-pink-50">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Matriks Penilaian</h3>
                <p class="text-sm text-gray-600 mt-1">Input nilai setiap smartphone pada kriteria yang ada</p>
            </div>
            <div class="text-sm text-gray-500">
                <?= count($alternatives) ?> Smartphone × <?= count($criteria) ?> Kriteria
            </div>
        </div>
    </div>

    <form method="POST" class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <th class="sticky left-0 z-10 px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase bg-gray-100 border-r-2 border-gray-300 min-w-[250px]">
                            Smartphone / Kriteria
                        </th>
                        <?php foreach ($criteria as $crit): ?>
                            <th class="px-4 py-4 text-center text-xs font-bold text-gray-700 uppercase border-r border-gray-300 min-w-[120px]">
                                <div class="font-bold text-rose-600 mb-1"><?= htmlspecialchars($crit['code']) ?></div>
                                <div class="text-xs font-normal text-gray-500 normal-case"><?= htmlspecialchars($crit['name']) ?></div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <?= $crit['type'] === 'benefit' ? '📈 Benefit' : '📉 Cost' ?>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($alternatives as $index => $alt): ?>
                        <tr class="<?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?> hover:bg-rose-50 transition-colors">
                            <td class="sticky left-0 z-10 px-6 py-4 font-semibold text-gray-900 border-r-2 border-gray-300 <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                <div class="flex items-center space-x-3">
                                    <span class="flex-shrink-0 w-8 h-8 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center text-sm font-bold">
                                        <?= $index + 1 ?>
                                    </span>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($alt['code']) ?></div>
                                        <div class="text-xs text-gray-600"><?= htmlspecialchars($alt['name']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <?php foreach ($criteria as $crit): ?>
                                <td class="px-4 py-4 border-r border-gray-200">
                                    <input type="number"
                                           name="rating_<?= $alt['id'] ?>_<?= $crit['id'] ?>"
                                           step="0.01"
                                           value="<?= $ratingsMatrix[$alt['id']][$crit['id']] ?? '' ?>"
                                           placeholder="0.00"
                                           class="w-full px-3 py-2 text-center text-sm font-semibold border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all hover:border-rose-300">
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex gap-3 justify-end">
            <button type="submit" name="save_all"
                    class="px-8 py-3 bg-gradient-to-r from-rose-600 to-pink-600 text-white font-semibold rounded-lg hover:from-rose-700 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-rose-500 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                💾 Simpan Semua Penilaian
            </button>
        </div>
    </form>
</div>

<?php elseif (($_GET['view'] ?? 'matrix') === 'individual'): ?>
<!-- Individual Input View -->
<div class="bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
        <h3 class="text-xl font-bold text-gray-900">Input Penilaian Individual</h3>
        <p class="text-sm text-gray-600 mt-1">Tambah atau update nilai satu per satu</p>
    </div>

    <form method="POST" class="p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    📱 Pilih Smartphone <span class="text-red-500">*</span>
                </label>
                <select name="alternative_id" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all">
                    <option value="">-- Pilih Smartphone --</option>
                    <?php foreach ($alternatives as $alt): ?>
                        <option value="<?= $alt['id'] ?>">
                            <?= htmlspecialchars($alt['code']) ?> - <?= htmlspecialchars($alt['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    📊 Pilih Kriteria <span class="text-red-500">*</span>
                </label>
                <select name="criteria_id" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all">
                    <option value="">-- Pilih Kriteria --</option>
                    <?php foreach ($criteria as $crit): ?>
                        <option value="<?= $crit['id'] ?>">
                            <?= htmlspecialchars($crit['code']) ?> - <?= htmlspecialchars($crit['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-3">
                💯 Nilai Penilaian <span class="text-red-500">*</span>
            </label>
            <input type="number" name="value" step="0.01" required
                   placeholder="Masukkan nilai (contoh: 5.00)"
                   class="w-full px-4 py-3 text-lg border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all">
            <p class="mt-2 text-sm text-gray-500">
                💡 Tip: Gunakan angka desimal untuk nilai yang lebih presisi (contoh: 4.5, 3.75)
            </p>
        </div>

        <div class="flex gap-3">
            <button type="submit" name="save_rating"
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-rose-600 to-pink-600 text-white font-semibold rounded-lg hover:from-rose-700 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-rose-500 shadow-lg hover:shadow-xl transition-all">
                💾 Simpan Penilaian
            </button>
            <a href="?view=matrix"
               class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all text-center">
                ↩️ Ke Matriks
            </a>
        </div>
    </form>
</div>

<?php else: ?>
<!-- List View -->
<div class="space-y-4">
    <?php if (empty($ratingsByAlternative)): ?>
        <div class="bg-white shadow-md rounded-xl p-12 text-center border border-gray-200">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada data penilaian</h3>
            <p class="text-sm text-gray-500 mb-6">Silakan tambahkan penilaian terlebih dahulu</p>
            <a href="?view=matrix" class="inline-block px-6 py-3 bg-rose-600 text-white font-semibold rounded-lg hover:bg-rose-700 transition-all">
                ➕ Tambah Penilaian
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-pink-50">
                <h3 class="text-xl font-bold text-gray-900">Daftar Lengkap Penilaian</h3>
                <p class="text-sm text-gray-600 mt-1">Semua penilaian dikelompokkan per smartphone</p>
            </div>
        </div>

        <?php foreach ($ratingsByAlternative as $altId => $altData): ?>
            <div class="bg-white shadow-md rounded-xl border-2 border-gray-200 overflow-hidden hover:border-rose-300 transition-all">
                <div class="px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 border-b-2 border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-rose-600 text-white rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-lg font-bold"><?= htmlspecialchars($altData['code']) ?></span>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900"><?= htmlspecialchars($altData['name']) ?></h4>
                                <p class="text-sm text-gray-500"><?= count($altData['ratings']) ?> kriteria dinilai</p>
                            </div>
                        </div>
                        <span class="px-4 py-2 bg-rose-100 text-rose-700 text-sm font-semibold rounded-lg">
                            <?= htmlspecialchars($altData['code']) ?>
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($altData['ratings'] as $rating): ?>
                            <div class="relative group">
                                <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-rose-300 hover:shadow-md transition-all bg-gradient-to-br from-white to-gray-50">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <div class="text-xs font-bold text-rose-600 uppercase tracking-wide mb-1">
                                                <?= htmlspecialchars($rating['crit_code']) ?>
                                            </div>
                                            <div class="text-sm font-semibold text-gray-700">
                                                <?= htmlspecialchars($rating['crit_name']) ?>
                                            </div>
                                        </div>
                                        <a href="ratings.php?action=delete&id=<?= $rating['id'] ?>"
                                           onclick="return confirmDelete('Hapus penilaian ini?')"
                                           class="opacity-0 group-hover:opacity-100 transition-opacity text-red-500 hover:text-red-700 p-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <div class="flex items-end justify-between">
                                            <span class="text-xs text-gray-500 font-medium">Nilai:</span>
                                            <span class="text-2xl font-bold text-rose-600">
                                                <?= formatNumber($rating['value']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<style>
.sticky.left-0 {
    box-shadow: 2px 0 5px rgba(0,0,0,0.05);
}
* {
    transition-property: border-color, background-color, box-shadow;
    transition-duration: 150ms;
    transition-timing-function: ease-in-out;
}
@media print {
    nav, button, a[href*="delete"] {
        display: none !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
