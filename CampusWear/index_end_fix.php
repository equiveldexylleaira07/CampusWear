<!-- COPY AND PASTE THIS TO REPLACE LINES 278-293 IN index.php (the script section at the end) -->

<script>
    // Define merchandiseData globally before loading other scripts
    const merchandiseData = <?php echo json_encode($merchandise); ?>;
    let currentPurchaseData = {};
    let currentPriceNumeric = 0;
</script>
<script src="assets/js/main.js"></script>
<script src="assets/js/ai-assistant.js"></script>
<script>
    // Load favorites on page load after all scripts are loaded
    <?php if (isset($_SESSION['user'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof loadFavorites === 'function') {
            loadFavorites();
        }
    });
    <?php endif; ?>
</script>
</body>
</html>
