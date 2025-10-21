// Global variables
let notificationSound = new Audio('notification.mp3');
let notificationCount = 0;
let socket;

// Sample data - In a real application, this would come from your backend
const sampleBins = [
    { id: 'BIN001', location: 'Building A - Lobby', type: 'General Waste', status: 'needs_attention', lastEmptied: '2023-10-20 08:30', capacity: 85, area: 'Downtown District' },
    { id: 'BIN002', location: 'Building A - 2nd Floor', type: 'Recycling', status: 'empty', lastEmptied: '2023-10-21 09:15', capacity: 15, area: 'Downtown District' },
    { id: 'BIN003', location: 'Building B - Cafeteria', type: 'Compost', status: 'full', lastEmptied: '2023-10-21 10:45', capacity: 95, area: 'Uptown District' },
    { id: 'BIN004', location: 'Building C - Entrance', type: 'General Waste', status: 'in_progress', lastEmptied: '2023-10-21 11:30', capacity: 45, area: 'Midtown District' },
    { id: 'BIN005', location: 'Building D - Break Room', type: 'Recycling', status: 'needs_attention', lastEmptied: '2023-10-20 15:20', capacity: 75, area: 'Uptown District' },
];

const sampleAlerts = [
    { id: 1, binId: 'BIN001', location: 'Building A - Lobby', type: 'full', status: 'pending', timestamp: '2023-10-22 10:30:00', priority: 'high' },
    { id: 2, binId: 'BIN003', location: 'Building B - Cafeteria', type: 'odor', status: 'pending', timestamp: '2023-10-22 11:15:00', priority: 'medium' },
    { id: 3, binId: 'BIN005', location: 'Building D - Break Room', type: 'damage', status: 'pending', timestamp: '2023-10-22 09:45:00', priority: 'high' },
    { id: 4, binId: 'BIN002', location: 'Building A - 2nd Floor', type: 'maintenance', status: 'in_progress', timestamp: '2023-10-21 14:20:00', priority: 'low' },
];

const sampleTaskHistory = [
    { id: 1, binId: 'BIN002', location: 'Building A - 2nd Floor', action: 'Emptied', status: 'completed', notes: 'Routine maintenance', timestamp: '2023-10-22 09:15:00', duration: '15 mins' },
    { id: 2, binId: 'BIN001', location: 'Building A - Lobby', action: 'Reported', status: 'completed', notes: 'Bin was full', timestamp: '2023-10-21 14:30:00', duration: '5 mins' },
    { id: 3, binId: 'BIN004', location: 'Building C - Entrance', action: 'Checked', status: 'completed', notes: 'Routine check', timestamp: '2023-10-21 11:30:00', duration: '10 mins' },
    { id: 4, binId: 'BIN003', location: 'Building B - Cafeteria', action: 'Reported', status: 'in_progress', notes: 'Foul odor detected', timestamp: '2023-10-21 11:15:00', duration: 'Ongoing' },
];

// Document ready
$(document).ready(function() {
    // Initialize the dashboard
    initDashboard();
    
    // Set up event listeners
    setupEventListeners();
    
    // Connect to WebSocket for real-time updates
    connectWebSocket();
    
    // Load initial data
    loadDashboardData();
});

// Initialize dashboard components
function initDashboard() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Set current date as default for date filter
    const today = new Date().toISOString().split('T')[0];
    $('#historyDateFilter').val(today);
}

// Set up event listeners
function setupEventListeners() {
    // Status update form submission
    $('#statusUpdateForm').on('submit', function(e) {
        e.preventDefault();
        updateBinStatus();
    });
    
    // Filter history button click
    $('#filterHistoryBtn').on('click', function() {
        loadTaskHistory();
    });
    
    // Alert sound toggle
    $('#alertSoundSwitch').on('change', function() {
        // Save preference to localStorage
        localStorage.setItem('alertSoundEnabled', $(this).is(':checked'));
    });
    
    // Load alert sound preference
    const alertSoundEnabled = localStorage.getItem('alertSoundEnabled') !== 'false';
    $('#alertSoundSwitch').prop('checked', alertSoundEnabled);
    
    // Search bins
    $('#searchBinsInput').on('keyup', function() {
        filterBinsTable();
    });
    
    // Filter bins dropdown
    $('.dropdown-item[data-filter]').on('click', function(e) {
        e.preventDefault();
        const filter = $(this).data('filter');
        $('.dropdown-item[data-filter]').removeClass('active');
        $(this).addClass('active');
        $('#filterBinsDropdown').html(`<i class="fas fa-filter me-1"></i> ${$(this).text()}`);
        filterBinsTable();
    });
    
    // Filter alerts dropdown
    $('.dropdown-item[data-status]').on('click', function(e) {
        e.preventDefault();
        const status = $(this).data('status');
        $('.dropdown-item[data-status]').removeClass('active');
        $(this).addClass('active');
        $('#filterStatusDropdown').html(`<i class="fas fa-filter me-1"></i> ${$(this).text()}`);
        loadTaskHistory();
    });
    
    // Mark all alerts as read
    $('#markAllReadBtn').on('click', function() {
        $('.alert-unread').removeClass('alert-unread');
        notificationCount = 0;
        $('#notificationBadge').text('').hide();
        showToast('All alerts marked as read', 'success');
    });
    
    // Clear all alerts
    $('#clearAlertsBtn').on('click', function() {
        if (confirm('Are you sure you want to clear all alerts? This action cannot be undone.')) {
            $('#alertsTableBody').empty().append(`
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="text-muted">No alerts found</div>
                    </td>
                </tr>
            `);
            notificationCount = 0;
            $('#notificationBadge').text('').hide();
            showToast('All alerts cleared', 'success');
        }
    });
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
}

// Connect to WebSocket for real-time updates
function connectWebSocket() {
    // In a real application, you would connect to your WebSocket server here
    // This is a placeholder for the actual WebSocket implementation
    console.log('Connecting to WebSocket server...');
    
    // Simulate receiving real-time updates
    setInterval(simulateRealTimeUpdate, 30000); // Every 30 seconds
}

// Simulate receiving a real-time update
function simulateRealTimeUpdate() {
    // Only simulate updates if the alerts tab is active
    if ($('#alerts').hasClass('active')) {
        const alertTypes = ['full', 'odor', 'damage', 'overflow'];
        const locations = ['Building A - Lobby', 'Building B - Cafeteria', 'Building C - Entrance', 'Building D - Break Room'];
        const statuses = ['pending', 'in_progress', 'completed'];
        
        const newAlert = {
            id: Date.now(),
            binId: 'BIN' + Math.floor(100 + Math.random() * 900),
            location: locations[Math.floor(Math.random() * locations.length)],
            type: alertTypes[Math.floor(Math.random() * alertTypes.length)],
            status: 'pending',
            timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19)
        };
        
        // Add the new alert
        addNewAlert(newAlert);
    }
}

// Add a new alert to the UI
function addNewAlert(alert) {
    // Update notification badge
    notificationCount++;
    $('#notificationBadge').text(notificationCount);
    
    // Play notification sound if enabled
    if ($('#alertSoundSwitch').is(':checked')) {
        notificationSound.play().catch(e => console.log('Audio play failed:', e));
    }
    
    // Add to recent alerts
    const alertRow = `
        <tr data-alert-id="${alert.id}" class="table-warning">
            <td>${formatTime(alert.timestamp)}</td>
            <td>${alert.binId}</td>
            <td>${alert.location}</td>
            <td><span class="badge bg-danger">${formatAlertType(alert.type)}</span></td>
            <td><span class="badge bg-warning">Pending</span></td>
            <td>
                <button class="btn btn-sm btn-primary btn-update-status" data-bs-toggle="modal" data-bs-target="#statusUpdateModal" data-bin-id="${alert.binId}">
                    Update Status
                </button>
            </td>
        </tr>
    `;
    
    // Add to the beginning of the table
    $('#recentAlertsBody').prepend(alertRow);
    
    // Also add to the alerts tab
    $('#alertsTableBody').prepend(alertRow);
    
    // Update counters
    updateDashboardCounters();
}

// Load dashboard data
function loadDashboardData() {
    // In a real application, you would fetch this data from your backend
    console.log('Loading dashboard data...');
    
    // Load assigned bins
    loadAssignedBins();
    
    // Load recent alerts
    loadRecentAlerts();
    
    // Load task history
    loadTaskHistory();
    
    // Update counters
    updateDashboardCounters();
}

// Load assigned bins
function loadAssignedBins() {
    const tbody = $('#assignedBinsBody');
    tbody.empty();
    
    if (sampleBins.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="text-muted">No bins assigned to your area</div>
                </td>
            </tr>
        `);
        return;
    }
    
    sampleBins.forEach(bin => {
        const row = `
            <tr data-bin-id="${bin.id}" data-status="${bin.status}" data-location="${bin.location.toLowerCase()}" data-type="${bin.type.toLowerCase()}">
                <td>${bin.id}</td>
                <td>${bin.location}</td>
                <td>${bin.type}</td>
                <td>${formatStatusBadge(bin.status)}</td>
                <td>${formatDateTime(bin.lastEmptied)}</td>
                <td class="text-end">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary btn-update-status" 
                                data-bs-toggle="modal" 
                                data-bs-target="#statusUpdateModal" 
                                data-bin-id="${bin.id}"
                                data-bs-placement="top" 
                                title="Update Status">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-view-details"
                                data-bs-placement="top"
                                title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // Update counters
    updateBinsCounters();
    
    // Add click handler for update status buttons
    $('.btn-update-status').on('click', function() {
        const binId = $(this).data('bin-id');
        const bin = sampleBins.find(b => b.id === binId);
        if (bin) {
            $('#binIdInput').val(binId);
            $('#statusSelect').val(bin.status);
            $('#notesInput').val('');
        }
    });
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
}

// Filter bins table based on search and filter criteria
function filterBinsTable() {
    const searchText = $('#searchBinsInput').val().toLowerCase();
    const activeFilter = $('.dropdown-item[data-filter].active').data('filter');
    
    $('tbody#assignedBinsBody tr').each(function() {
        const $row = $(this);
        const status = $row.data('status');
        const location = $row.data('location') || '';
        const type = $row.data('type') || '';
        const id = $row.data('bin-id') || '';
        
        // Apply status filter
        const statusMatch = (activeFilter === 'all' || status === activeFilter || 
                           (activeFilter === 'needs_attention' && status === 'needs_attention'));
        
        // Apply search filter
        const searchMatch = !searchText || 
                          location.includes(searchText) || 
                          type.includes(searchText) || 
                          id.includes(searchText);
        
        // Show/hide row based on filters
        $row.toggle(statusMatch && searchMatch);
    });
    
    // Update counters
    updateBinsCounters();
}

// Update bins counters
function updateBinsCounters() {
    const visibleCount = $('tbody#assignedBinsBody tr:visible').length;
    const totalCount = sampleBins.length;
    
    // Update counters
    $('#showingBinsCount').text(visibleCount);
    $('#totalBinsCount').text(totalCount);
    
    // Show/hide no results message
    const $noResults = $('tbody#assignedBinsBody tr.no-results');
    if (visibleCount === 0 && $noResults.length === 0) {
        $('tbody#assignedBinsBody').append(`
            <tr class="no-results">
                <td colspan="6" class="text-center py-4">
                    <div class="text-muted">No bins match your search criteria</div>
                </td>
            </tr>
        `);
    } else if (visibleCount > 0) {
        $('tbody#assignedBinsBody tr.no-results').remove();
    }
}

// Load recent alerts
function loadRecentAlerts() {
    const tbody = $('#recentAlertsBody');
    tbody.empty();
    
    sampleAlerts.forEach(alert => {
        const row = `
            <tr data-alert-id="${alert.id}" class="${alert.status === 'pending' ? 'table-warning' : ''}">
                <td>${formatTime(alert.timestamp)}</td>
                <td>${alert.binId}</td>
                <td>${alert.location}</td>
                <td><span class="badge bg-${getAlertTypeClass(alert.type)}">${formatAlertType(alert.type)}</span></td>
                <td>${formatStatusBadge(alert.status)}</td>
                <td>
                    <button class="btn btn-sm btn-primary btn-update-status" data-bs-toggle="modal" data-bs-target="#statusUpdateModal" data-bin-id="${alert.binId}">
                        Update Status
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // Also update the alerts tab
    loadAlertsTab();
}

// Load alerts tab
function loadAlertsTab() {
    const tbody = $('#alertsTableBody');
    tbody.empty();

    // Sort alerts by timestamp (newest first) and priority
    const sortedAlerts = [...sampleAlerts].sort((a, b) => {
        // First sort by priority (high to low)
        const priorityOrder = { high: 3, medium: 2, low: 1 };
        const priorityDiff = (priorityOrder[b.priority] || 0) - (priorityOrder[a.priority] || 0);
        if (priorityDiff !== 0) return priorityDiff;

        // Then sort by timestamp (newest first)
        return new Date(b.timestamp) - new Date(a.timestamp);
    });

    if (sortedAlerts.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="text-muted">No alerts found</div>
                </td>
            </tr>
        `);
    } else {
        sortedAlerts.forEach(alert => {
            const isUnread = alert.status === 'pending';
            const priorityClass = alert.priority ? `alert-priority-${alert.priority}` : '';

            const row = `
                <tr data-alert-id="${alert.id}" class="${isUnread ? 'alert-unread' : ''} ${priorityClass}">
                    <td>
                        <div class="d-flex align-items-center">
                            ${isUnread ? '<span class="badge bg-danger badge-dot me-2"></span>' : ''}
                            <span>${formatTime(alert.timestamp)}</span>
                        </div>
                    </td>
                    <td>${alert.binId}</td>
                    <td>${alert.location}</td>
                    <td>
                        <span class="badge ${getAlertTypeClass(alert.type)} ${alert.priority === 'high' ? 'alert-high' : ''}">
                            ${formatAlertType(alert.type)}
                            ${alert.priority === 'high' ? ' <i class="fas fa-exclamation-triangle"></i>' : ''}
                        </span>
                    </td>
                    <td>${formatStatusBadge(alert.status)}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-update-status" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#statusUpdateModal" 
                                    data-bin-id="${alert.binId}"
                                    data-bs-placement="top"
                                    title="Update Status">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-view-alert"
                                    data-alert-id="${alert.id}"
                                    data-bs-placement="top"
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-dismiss-alert"
                                    data-alert-id="${alert.id}"
                                    data-bs-placement="top"
                                    title="Dismiss Alert">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        // Add click handler for update status buttons
        $('.btn-update-status').on('click', function() {
            const binId = $(this).data('bin-id');
            const bin = sampleBins.find(b => b.id === binId);
            if (bin) {
                $('#binIdInput').val(binId);
                $('#statusSelect').val(bin.status);
                $('#notesInput').val('');
            }
        });

        // Add click handler for view alert buttons
        $('.btn-view-alert').on('click', function() {
            const alertId = $(this).data('alert-id');
            const alert = sampleAlerts.find(a => a.id === alertId);
            if (alert) {
                // In a real app, this would show a modal with alert details
                console.log('Viewing alert details:', alert);
                showToast(`Viewing details for alert #${alertId}`, 'info');

                // Mark as read
                $(`tr[data-alert-id="${alertId}"]`).removeClass('alert-unread');
                updateNotificationBadge();
            }
        });

        // Add click handler for dismiss alert buttons
        $('.btn-dismiss-alert').on('click', function(e) {
            e.stopPropagation();
            const alertId = $(this).data('alert-id');
            const alertIndex = sampleAlerts.findIndex(a => a.id === alertId);

            if (alertIndex !== -1) {
                if (confirm('Are you sure you want to dismiss this alert?')) {
                    // In a real app, this would send a request to the server
                    sampleAlerts.splice(alertIndex, 1);
                    $(`tr[data-alert-id="${alertId}"]`).fadeOut(300, function() {
                        $(this).remove();
                        updateAlertsCounters();
                        updateNotificationBadge();
                        showToast('Alert dismissed', 'success');
                    });
                }
            }
        });
    }

    // Update counters
    updateAlertsCounters();

    // Update notification badge
    updateNotificationBadge();

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
}

// Update alerts counters
function updateAlertsCounters() {
    const pendingAlerts = sampleAlerts.filter(alert => alert.status === 'pending').length;
    const totalAlerts = sampleAlerts.length;

    // Update counters
    $('#showingAlertsCount').text(totalAlerts);
    $('#totalAlertsCount').text(totalAlerts);

    // Update notification badge
    notificationCount = pendingAlerts;
    updateNotificationBadge();
}

// Update notification badge
function updateNotificationBadge() {
    const $badge = $('#notificationBadge');
    if (notificationCount > 0) {
        $badge.text(notificationCount).show();
    } else {
        $badge.text('').hide();
    }
}

// Load task history
function loadTaskHistory() {
    const tbody = $('#taskHistoryBody');
    tbody.empty();

    const dateFilter = $('#historyDateFilter').val();
    const statusFilter = $('.dropdown-item[data-status].active').data('status');

    // Filter tasks
    let filteredTasks = [...sampleTaskHistory];

    if (dateFilter) {
        filteredTasks = filteredTasks.filter(task => {
            return task.timestamp.startsWith(dateFilter);
        });
    }

    if (statusFilter && statusFilter !== 'all') {
        filteredTasks = filteredTasks.filter(task => {
            return task.status === statusFilter;
        });
    }

    // Sort by timestamp (newest first)
    filteredTasks.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));

    if (filteredTasks.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="text-muted">No task history found for the selected filters</div>
                </td>
            </tr>
        `);
    } else {
        filteredTasks.forEach(task => {
            const row = `
                <tr data-task-id="${task.id}">
                    <td>${formatDateTime(task.timestamp)}</td>
                    <td>${task.binId}</td>
                    <td>${task.location}</td>
                    <td>${task.action}</td>
                    <td>${formatStatusBadge(task.status)}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-view-details" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#taskDetailsModal" 
                                    data-task-id="${task.id}" 
                                    data-bs-placement="top" 
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${task.status === 'completed' ? `
                            <button class="btn btn-outline-secondary btn-print-report"
                                    data-bs-placement="top"
                                    title="Print Report">
                                <i class="fas fa-print"></i>
                            </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        // Add click handler for view details buttons
        $('.btn-view-details').on('click', function() {
            const taskId = $(this).data('task-id');
            const task = sampleTaskHistory.find(t => t.id === taskId);
            if (task) {
                // In a real app, this would show a modal with task details
                console.log('Viewing task details:', task);
                showToast(`Viewing details for task #${taskId}`, 'info');
            }
        });

        // Add click handler for print buttons
        $('.btn-print-report').on('click', function(e) {
            e.stopPropagation();
            const taskId = $(this).closest('tr').data('task-id');
            // In a real app, this would open a print dialog or generate a PDF
            console.log('Printing report for task:', taskId);
            showToast('Generating printable report...', 'info');
        });
    }

    // Update counters
    $('#showingTasksCount').text(filteredTasks.length);
    $('#totalTasksCount').text(sampleTaskHistory.length);

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
}

// Update bin status
function updateBinStatus() {
    const binId = $('#binIdInput').val();
    const status = $('#statusSelect').val();
    const notes = $('#notesInput').val();

    if (!binId || !status) {
        alert('Please select a status');
        return;
    }

    // In a real application, you would send this data to your backend
    console.log(`Updating bin ${binId} status to ${status} with notes: ${notes}`);

    // Show success message
    alert('Status updated successfully!');

    // Close the modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('statusUpdateModal'));
    modal.hide();

    // Reset the form
    $('#statusUpdateForm')[0].reset();

    // Reload the data
    loadDashboardData();
}

// Update dashboard counters
function updateDashboardCounters() {
    // In a real application, these would come from your backend
    const pendingTasks = sampleAlerts.filter(alert => alert.status === 'pending').length;
    const completedToday = sampleTaskHistory.filter(task => {
        const today = new Date().toISOString().split('T')[0];
        return task.timestamp.startsWith(today) && task.status === 'completed';
    }).length;

    // Update the UI
    $('#assignedBinsCount').text(sampleBins.length);
    $('#pendingTasksCount').text(pendingTasks);
    $('#completedTodayCount').text(completedToday);

    // Update notification badge
    if (pendingTasks > 0) {
        $('#notificationBadge').text(pendingTasks).removeClass('d-none');
    } else {
        $('#notificationBadge').addClass('d-none');
    }
}

// Helper function to format status badge
function formatStatusBadge(status) {
    const statusMap = {
        'empty': { class: 'bg-success', text: 'Empty', icon: 'fa-check-circle' },
        'in_progress': { class: 'bg-info', text: 'In Progress', icon: 'fa-spinner fa-spin' },
        'full': { class: 'bg-warning', text: 'Full', icon: 'fa-exclamation-triangle' },
        'needs_attention': { class: 'bg-danger', text: 'Needs Attention', icon: 'fa-exclamation-circle' },
        'out_of_service': { class: 'bg-secondary', text: 'Out of Service', icon: 'fa-times-circle' },
        'completed': { class: 'bg-success', text: 'Completed', icon: 'fa-check-circle' },
        'pending': { class: 'bg-warning', text: 'Pending', icon: 'fa-clock' }
    };

    const statusInfo = statusMap[status] || { class: 'bg-secondary', text: status, icon: 'fa-question-circle' };
    return `<span class="badge ${statusInfo.class} d-inline-flex align-items-center">
                <i class="fas ${statusInfo.icon} me-1"></i>
                ${statusInfo.text}
            </span>`;
}

// Helper function to format alert type
function formatAlertType(type) {
    const typeMap = {
        'full': 'Bin Full',
        'odor': 'Foul Odor',
        'damage': 'Bin Damaged',
        'overflow': 'Overflowing',
        'maintenance': 'Maintenance Required',
        'temperature': 'High Temperature',
        'fire': 'Fire Hazard',
        'vandalism': 'Vandalism',
        'missing': 'Bin Missing',
        'contamination': 'Contamination'
    };

    return typeMap[type] || type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Helper function to get alert type class
function getAlertTypeClass(type) {
    const typeMap = {
        'full': 'bg-warning text-dark',
        'odor': 'bg-danger',
        'damage': 'bg-danger',
        'overflow': 'bg-warning text-dark',
        'maintenance': 'bg-info text-dark',
        'temperature': 'bg-danger',
        'fire': 'bg-danger',
        'vandalism': 'bg-danger',
        'missing': 'bg-dark',
        'contamination': 'bg-purple'
    };

    return typeMap[type] || 'bg-secondary';
}

// Helper function to format date and time
function formatDateTime(datetimeStr) {
    if (!datetimeStr) return 'N/A';

    try {
        const date = new Date(datetimeStr);
        if (isNaN(date.getTime())) return 'Invalid date';

        // Format as 'MMM d, yyyy h:mm a' (e.g., 'Oct 21, 2023 2:30 PM')
        const options = { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        };

        return date.toLocaleString('en-US', options);
    } catch (e) {
        console.error('Error formatting date:', e);
        return 'Invalid date';
    }
}

// Helper function to format time
function formatTime(datetimeStr) {
    if (!datetimeStr) return 'N/A';

    try {
        const date = new Date(datetimeStr);
        if (isNaN(date.getTime())) return '--:--';

        // Format as 'h:mm a' (e.g., '2:30 PM')
        return date.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
    } catch (e) {
        console.error('Error formatting time:', e);
        return '--:--';
    }
}

// Helper function to show toast notifications
function showToast(message, type = 'info') {
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const toast = document.createElement('div');
    toast.id = toastId;
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');

    // Get icon based on type
    let icon = 'info-circle';
    if (type === 'success') icon = 'check-circle';
    else if (type === 'warning') icon = 'exclamation-triangle';
    else if (type === 'danger') icon = 'times-circle';

    // Set toast content
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${icon} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    // Add to toast container
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }

    toastContainer.prepend(toast);

    // Initialize and show the toast
    const bsToast = new bootstrap.Toast(toast, { autohide: true, delay: 5000 });
    bsToast.show();

    // Remove toast after it's hidden
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });

    return toastId;
}
