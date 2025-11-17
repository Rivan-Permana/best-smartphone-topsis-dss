</div>
            </main>
        </div>
    </div>

    <script>
        // Auto-hide alert messages after 5 seconds
        setTimeout(() => {
            const alertMessage = document.getElementById('system-alert-message');
            if (alertMessage) {
                alertMessage.style.transition = 'opacity 0.5s';
                alertMessage.style.opacity = '0';
                setTimeout(() => alertMessage.remove(), 500);
            }
        }, 5000);

        // Confirm delete actions
        function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
            return confirm(message);
        }

        // Search functionality
        function handleSearch(event) {
            if (event.key === 'Enter') {
                const searchInput = event.target;
                const url = new URL(window.location.href);
                url.searchParams.set('search', searchInput.value);
                url.searchParams.set('page', '1');
                window.location.href = url.toString();
            }
        }
    </script>
</body>
</html>
