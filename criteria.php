<?php
include 'includes/header.php';

$db = Database::getInstance();
$action = $_GET['action'] ?? 'list';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $code = sanitize($_POST['code']);
        $name = sanitize($_POST['name']);
        $weight = floatval($_POST['weight']);
        $type = sanitize($_POST['type']);

        try {
            $db->execute(
                "INSERT INTO criteria (code, name, weight, type) VALUES (?, ?, ?, ?)",
                [$code, $name, $weight, $type]
            );
            redirect('criteria.php', 'Kriteria berhasil ditambahkan!', 'success');
        } catch (Exception $e) {
            redirect('criteria.php', 'Gagal menambahkan kriteria: ' . $e->getMessage(), 'error');
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $code = sanitize($_POST['code']);
        $name = sanitize($_POST['name']);
        $weight = floatval($_POST['weight']);
        $type = sanitize($_POST['type']);

        try {
            $db->execute(
                "UPDATE criteria SET code = ?, name = ?, weight = ?, type = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$code, $name, $weight, $type, $id]
            );
            redirect('criteria.php', 'Kriteria berhasil diupdate!', 'success');
        } catch (Exception $e) {
            redirect('criteria.php', 'Gagal mengupdate kriteria: ' . $e->getMessage(), 'error');
        }
    }
}

// Handle delete
if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $db->execute("DELETE FROM criteria WHERE id = ?", [$id]);
        redirect('criteria.php', 'Kriteria berhasil dihapus!', 'success');
    } catch (Exception $e) {
        redirect('criteria.php', 'Gagal menghapus kriteria: ' . $e->getMessage(), 'error');
    }
}

// Get data for edit
$editData = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $editData = $db->fetchOne("SELECT * FROM criteria WHERE id = ?", [$id]);
}

// Pagination and search
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 10;

$whereClause = '';
$params = [];
if ($search) {
    $whereClause = "WHERE code LIKE ? OR name LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$totalItems = $db->fetchOne("SELECT COUNT(*) as count FROM criteria $whereClause", $params)['count'];
$pagination = paginate($totalItems, $perPage, $page);

$criteria = $db->fetchAll(
    "SELECT * FROM criteria $whereClause ORDER BY code LIMIT ? OFFSET ?",
    array_merge($params, [$perPage, $pagination['offset']])
);
?>

<!-- Add/Edit Form -->
<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="bg-white shadow-md rounded-xl p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">
        <?= $action === 'add' ? 'Tambah Kriteria Baru' : 'Edit Kriteria' ?>
    </h3>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Kriteria *</label>
                <input type="text" name="code" required
                       value="<?= htmlspecialchars($editData['code'] ?? '') ?>"
                       placeholder="Contoh: C1"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kriteria *</label>
                <input type="text" name="name" required
                       value="<?= htmlspecialchars($editData['name'] ?? '') ?>"
                       placeholder="Contoh: Harga HP"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Bobot *</label>
                <input type="number" name="weight" step="0.0001" required
                       value="<?= $editData['weight'] ?? '' ?>"
                       placeholder="Contoh: 4"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe *</label>
                <select name="type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-500">
                    <option value="">Pilih Tipe</option>
                    <option value="benefit" <?= ($editData['type'] ?? '') === 'benefit' ? 'selected' : '' ?>>Benefit (Keuntungan)</option>
                    <option value="cost" <?= ($editData['type'] ?? '') === 'cost' ? 'selected' : '' ?>>Cost (Biaya)</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" name="<?= $action ?>"
                    class="px-4 py-2 bg-rose-600 text-white rounded-md hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500">
                <?= $action === 'add' ? 'Tambah Kriteria' : 'Update Kriteria' ?>
            </button>
            <a href="criteria.php"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none">
                Batal
            </a>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- List View -->
<?php if ($action === 'list'): ?>
<!-- Search and Actions -->
<div class="bg-white shadow-md rounded-t-lg p-4 flex flex-col sm:flex-row justify-between items-center gap-4">
    <div class="w-full sm:w-auto">
        <div class="relative">
            <input type="text"
                   id="searchInput"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Cari kriteria..."
                   onkeypress="handleSearch(event)"
                   class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-500">
            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
    <a href="criteria.php?action=add"
       class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-rose-600 text-white rounded-md hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Kriteria
    </a>
</div>

<!-- Table -->
<div class="bg-white shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kriteria</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if (empty($criteria)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-lg font-medium">Tidak ada data kriteria</p>
                        <p class="text-sm mt-1">Silakan tambahkan kriteria terlebih dahulu</p>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($criteria as $row): ?>
                    <tr class="hover:bg-rose-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['code']) ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-900"><?= htmlspecialchars($row['name']) ?></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-900"><?= formatNumber($row['weight']) ?></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?= formatCriteriaType($row['type']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="criteria.php?action=edit&id=<?= $row['id'] ?>"
                               class="text-rose-600 hover:text-indigo-900 mr-4 inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>
                            <a href="criteria.php?action=delete&id=<?= $row['id'] ?>"
                               onclick="return confirmDelete('Apakah Anda yakin ingin menghapus kriteria ini?')"
                               class="text-red-600 hover:text-red-900 inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php renderPagination($pagination, 'criteria.php?search=' . urlencode($search)); ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
