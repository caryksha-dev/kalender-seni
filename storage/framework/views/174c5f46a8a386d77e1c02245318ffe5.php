

<?php $__env->startSection('title', 'Kalender Pameran'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col">
        <h1 class="display-5 fw-bold text-primary">
            <i class="bi bi-calendar-event"></i> Kalender Pameran
        </h1>
        <p class="lead">Jelajahi jadwal pameran seni terbaru di galeri kami</p>
    </div>
</div>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <!-- Filters Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-filter"></i> Filter</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Kategori:</label>
                    <select class="form-select" id="categoryFilter">
                        <option value="all">Semua Kategori</option>
                        <option value="lukisan">Lukisan</option>
                        <option value="patung">Patung</option>
                        <option value="fotografi">Fotografi</option>
                        <option value="digital">Digital Art</option>
                        <option value="instalasi">Instalasi</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status:</label>
                    <select class="form-select" id="statusFilter">
                        <option value="all">Semua Status</option>
                        <option value="upcoming">Akan Datang</option>
                        <option value="ongoing">Sedang Berlangsung</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>
                
                <button class="btn btn-primary w-100" onclick="applyFilters()">
                    <i class="bi bi-search"></i> Terapkan Filter
                </button>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Statistik</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Akan Datang:</span>
                    <span class="badge bg-primary" id="upcomingCount">0</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Berlangsung:</span>
                    <span class="badge bg-success" id="ongoingCount">0</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Selesai:</span>
                    <span class="badge bg-secondary" id="completedCount">0</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong id="totalCount">0</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Calendar -->
    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h4 class="mb-0"><i class="bi bi-calendar3"></i> Kalender Pameran</h4>
            </div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <p><strong>Artis:</strong> <span id="modalArtist"></span></p>
                        <p><strong>Tanggal:</strong> <span id="modalDate"></span></p>
                        <p><strong>Waktu:</strong> <span id="modalTime"></span></p>
                        <p><strong>Lokasi:</strong> <span id="modalLocation"></span></p>
                        <p><strong>Kategori:</strong> <span id="modalCategory"></span></p>
                        <p><strong>Harga Tiket:</strong> <span id="modalPrice"></span></p>
                        <div class="mt-3">
                            <strong>Deskripsi:</strong>
                            <p id="modalDescription" class="mt-2"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span class="badge" id="modalStatusBadge"></span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block">Kapasitas</small>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" id="capacityBar"></div>
                                    </div>
                                    <small class="text-muted" id="capacityText"></small>
                                </div>
                                <button class="btn btn-primary w-100 mb-2" id="registerBtn">
                                    <i class="bi bi-ticket-perforated"></i> Daftar Pameran
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let calendar;
    
    // Initialize calendar
    function initCalendar() {
        const calendarEl = document.getElementById('calendar');
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            events: function(fetchInfo, successCallback, failureCallback) {
                const category = document.getElementById('categoryFilter').value;
                const status = document.getElementById('statusFilter').value;
                
                let url = '/api/exhibitions/events?start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr;
                if (category !== 'all') url += '&category=' + category;
                if (status !== 'all') url += '&status=' + status;
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        const events = data.map(event => ({
                            ...event,
                            color: getCategoryColor(event.extendedProps.category)
                        }));
                        successCallback(events);
                    })
                    .catch(error => {
                        console.error('Error loading events:', error);
                        failureCallback(error);
                    });
            },
            eventClick: function(info) {
                showEventModal(info.event);
            }
        });
        
        calendar.render();
        loadStatistics();
    }
    
    function loadStatistics() {
        fetch('/api/exhibitions/statistics')
            .then(response => response.json())
            .then(data => {
                document.getElementById('upcomingCount').textContent = data.upcoming || 0;
                document.getElementById('ongoingCount').textContent = data.ongoing || 0;
                document.getElementById('completedCount').textContent = data.completed || 0;
                document.getElementById('totalCount').textContent = data.total || 0;
            })
            .catch(error => {
                console.error('Error loading statistics:', error);
            });
    }
    
    function getCategoryColor(category) {
        switch(category) {
            case 'lukisan': return '#3498db';
            case 'patung': return '#e74c3c';
            case 'fotografi': return '#2ecc71';
            case 'digital': return '#9b59b6';
            case 'instalasi': return '#f39c12';
            default: return '#95a5a6';
        }
    }
    
    function showEventModal(event) {
        const props = event.extendedProps;
        
        document.getElementById('modalTitle').textContent = event.title;
        document.getElementById('modalArtist').textContent = props.artist;
        document.getElementById('modalDate').textContent = 
            new Date(event.start).toLocaleDateString('id-ID') + 
            (event.start !== event.end ? 
             ' - ' + new Date(event.end).toLocaleDateString('id-ID') : '');
        document.getElementById('modalTime').textContent = props.time || '09:00 - 18:00';
        document.getElementById('modalLocation').textContent = props.location;
        document.getElementById('modalCategory').textContent = props.category;
        document.getElementById('modalPrice').textContent = props.price;
        document.getElementById('modalDescription').textContent = props.description;
        
        // Status badge
        const statusBadge = document.getElementById('modalStatusBadge');
        statusBadge.textContent = props.status === 'upcoming' ? 'Akan Datang' : 
                                 props.status === 'ongoing' ? 'Berlangsung' : 'Selesai';
        statusBadge.className = `badge bg-${props.status === 'upcoming' ? 'warning' : 
                                         props.status === 'ongoing' ? 'success' : 'secondary'}`;
        
        // Capacity bar
        if (props.capacity) {
            const percentage = Math.min(100, (props.registered / props.capacity) * 100);
            document.getElementById('capacityBar').style.width = percentage + '%';
            document.getElementById('capacityText').textContent = 
                `${props.registered} dari ${props.capacity} peserta`;
        } else {
            document.getElementById('capacityBar').style.display = 'none';
            document.getElementById('capacityText').textContent = 'Kuota tidak terbatas';
        }
        
        // Register button
        const registerBtn = document.getElementById('registerBtn');
        registerBtn.onclick = function() {
            registerForEvent(event.id);
        };
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('eventModal'));
        modal.show();
    }
    
    async function registerForEvent(eventId) {
        if (confirm('Apakah Anda yakin ingin mendaftar untuk pameran ini?')) {
            try {
                const response = await fetch(`/api/exhibitions/${eventId}/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Pendaftaran berhasil!');
                    calendar.refetchEvents();
                    loadStatistics();
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
                    modal.hide();
                } else {
                    alert('Pendaftaran gagal: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }
    }
    
    window.applyFilters = function() {
        calendar.refetchEvents();
        loadStatistics();
    };
    
    // Initialize
    initCalendar();
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\laragon\www\galeri-pameran\resources\views/frontend/calendar/index.blade.php ENDPATH**/ ?>