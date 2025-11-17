<?php
/**
 * Helper Functions
 * SPK TOPSIS - Smartphone Selection System
 */

/**
 * Format number with decimal places
 */
function formatNumber($number, $decimals = 4) {
    return number_format($number, $decimals, '.', '');
}

/**
 * Get current page from URL
 */
function getCurrentPage() {
    $page = basename($_SERVER['PHP_SELF'], '.php');
    return $page;
}

/**
 * Check if current page is active
 */
function isActivePage($page) {
    return getCurrentPage() === $page;
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to page
 */
function redirect($page, $message = '', $type = 'success') {
    $url = $page;
    if ($message) {
        $url .= '?message=' . urlencode($message) . '&type=' . $type;
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Display alert message
 */
function displayMessage() {
    if (isset($_GET['message'])) {
        $message = sanitize($_GET['message']);
        $type = isset($_GET['type']) ? sanitize($_GET['type']) : 'success';

        $bgColor = $type === 'success' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800';
        $icon = $type === 'success' ?
            '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>' :
            '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';

        echo "<div id='system-alert-message' class='mb-6 p-4 border rounded-lg {$bgColor} flex items-center'>
                <span class='mr-3'>{$icon}</span>
                <span>{$message}</span>
              </div>";
    }
}

/**
 * Get statistics for dashboard
 */
function getStatistics() {
    $db = Database::getInstance();

    $criteriaCount = $db->fetchOne("SELECT COUNT(*) as count FROM criteria")['count'];
    $alternativesCount = $db->fetchOne("SELECT COUNT(*) as count FROM alternatives")['count'];
    $ratingsCount = $db->fetchOne("SELECT COUNT(*) as count FROM ratings")['count'];
    $calculationExists = $db->fetchOne("SELECT COUNT(*) as count FROM calculation_results")['count'] > 0;

    return [
        'criteria' => $criteriaCount,
        'alternatives' => $alternativesCount,
        'ratings' => $ratingsCount,
        'calculated' => $calculationExists
    ];
}

/**
 * Get top 3 smartphones
 */
function getTop3Smartphones() {
    $db = Database::getInstance();
    return $db->fetchAll(
        "SELECT cr.*, a.code, a.name
         FROM calculation_results cr
         JOIN alternatives a ON cr.alternative_id = a.id
         WHERE cr.ranking <= 3
         ORDER BY cr.ranking
         LIMIT 3"
    );
}

/**
 * Pagination helper
 */
function paginate($totalItems, $itemsPerPage = 10, $currentPage = 1) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;

    return [
        'total_items' => $totalItems,
        'items_per_page' => $itemsPerPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}

/**
 * Render pagination links
 */
function renderPagination($pagination, $baseUrl) {
    if ($pagination['total_pages'] <= 1) return;

    $html = '<div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 rounded-b-lg">';
    $html .= '<div class="flex flex-1 justify-between sm:hidden">';

    // Previous button (mobile)
    if ($pagination['has_prev']) {
        $prevPage = $pagination['current_page'] - 1;
        $html .= '<a href="' . $baseUrl . '&page=' . $prevPage . '" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>';
    }

    // Next button (mobile)
    if ($pagination['has_next']) {
        $nextPage = $pagination['current_page'] + 1;
        $html .= '<a href="' . $baseUrl . '&page=' . $nextPage . '" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>';
    }

    $html .= '</div>';
    $html .= '<div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">';
    $html .= '<div><p class="text-sm text-gray-700">Showing <span class="font-medium">' . (($pagination['current_page'] - 1) * $pagination['items_per_page'] + 1) . '</span> to <span class="font-medium">' . min($pagination['current_page'] * $pagination['items_per_page'], $pagination['total_items']) . '</span> of <span class="font-medium">' . $pagination['total_items'] . '</span> results</p></div>';

    // Page numbers
    $html .= '<div><nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">';

    // Previous button
    if ($pagination['has_prev']) {
        $prevPage = $pagination['current_page'] - 1;
        $html .= '<a href="' . $baseUrl . '&page=' . $prevPage . '" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" /></svg>
                  </a>';
    }

    // Page numbers
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        if ($i == $pagination['current_page']) {
            $html .= '<span class="relative z-10 inline-flex items-center bg-rose-600 px-4 py-2 text-sm font-semibold text-white">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $baseUrl . '&page=' . $i . '" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">' . $i . '</a>';
        }
    }

    // Next button
    if ($pagination['has_next']) {
        $nextPage = $pagination['current_page'] + 1;
        $html .= '<a href="' . $baseUrl . '&page=' . $nextPage . '" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" /></svg>
                  </a>';
    }

    $html .= '</nav></div></div></div>';

    echo $html;
}

/**
 * Format criteria type badge
 */
function formatCriteriaType($type) {
    $color = $type === 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
    $text = $type === 'benefit' ? 'Benefit' : 'Cost';
    return "<span class='px-2 py-1 text-xs font-semibold rounded-full {$color}'>{$text}</span>";
}

/**
 * Format ranking badge
 */
function formatRanking($rank) {
    if ($rank == 1) {
        return "<span class='px-3 py-1 text-sm font-bold rounded-full bg-yellow-100 text-yellow-800 inline-flex items-center'>
                    <svg class='w-4 h-4 mr-1' fill='currentColor' viewBox='0 0 20 20'><path d='M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z'/></svg>
                    #{$rank}
                </span>";
    } elseif ($rank <= 3) {
        return "<span class='px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800'>#{$rank}</span>";
    } else {
        return "<span class='px-3 py-1 text-sm rounded-full bg-gray-50 text-gray-600'>#{$rank}</span>";
    }
}
