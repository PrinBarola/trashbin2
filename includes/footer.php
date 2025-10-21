            </div> <!-- End of container-fluid -->
        </div> <!-- End of main-content -->
    </div> <!-- End of d-flex -->

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/Trashbin/assets/js/main.js"></script>
    
    <!-- Initialize tooltips -->
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Refresh data every 30 seconds
        function refreshData() {
            if (typeof updateDashboardData === 'function') {
                updateDashboardData();
            }
        }
        
        // Set interval only if on dashboard
        if (window.location.pathname.includes('dashboard')) {
            setInterval(refreshData, 30000);
        }
    </script>
</body>
</html>
