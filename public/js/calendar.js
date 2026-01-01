// Calendar Application
class CalendarApp {
    constructor() {
        this.calendar = null;
        this.events = [];
        this.filters = {
            category: 'all',
            status: 'all',
            month: new Date().toISOString().slice(0, 7)
        };
        this.currentView = 'month';
        this.currentEventId = null;
        
        this.init();
    }
    
    init() {
        this.initCalendar();
        this.loadEvents();
        this.loadStatistics();
        this.loadFeaturedExhibitions();
        this.setupEventListeners();
        this.setupRealtimeUpdates();
    }
    
    initCalendar() {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;
        
        this.calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            firstDay: 1, // Monday
            height: 'auto',
            eventDisplay: 'block',
            events: (info, successCallback, failureCallback) => {
                this.fetchEvents(info.start, info.end)
                    .then(events => successCallback(events))
                    .catch(error => {
                        console.error('Error loading events:', error);
                        failureCallback(error);
                    });
            },
            eventClick: (info) => {
                this.showEventModal(info.event);
            },
            eventDidMount: (info) => {
                // Add category class
                const category = info.event.extendedProps.category;
                if (category) {
                    info.el.classList.add(`event-${category}`);
                }
                
                // Add tooltip
                info.el.title = `${info.event.title}\n${info.event.extendedProps.location}`;
            },
            datesSet: (info) => {
                // Update month filter when calendar changes
                const currentDate = info.view.currentStart;
                const month = currentDate.toISOString().slice(0, 7);
                const monthFilter = document.getElementById('monthFilter');
                if (monthFilter) {
                    monthFilter.value = month;
                }
                this.filters.month = month;
            }
        });
        
        this.calendar.render();
    }
    
    async fetchEvents(start, end) {
        try {
            const response = await fetch(`/api/exhibitions/events?start=${start.toISOString().slice(0,10)}&end=${end.toISOString().slice(0,10)}`);
            const events = await response.json();
            
            // Apply filters
            return events.filter(event => {
                const categoryMatch = this.filters.category === 'all' || 
                                     event.extendedProps.category === this.filters.category;
                const statusMatch = this.filters.status === 'all' || 
                                   event.extendedProps.status === this.filters.status;
                return categoryMatch && statusMatch;
            });
        } catch (error) {
            console.error('Error fetching events:', error);
            return [];
        }
    }
    
    async loadEvents() {
        const now = new Date();
        const start = new Date(now.getFullYear(), now.getMonth() - 1, 1);
        const end = new Date(now.getFullYear(), now.getMonth() + 2, 0);
        
        try {
            const response = await fetch(`/api/exhibitions/events?start=${start.toISOString().slice(0,10)}&end=${end.toISOString().slice(0,10)}`);
            this.events = await response.json();
        } catch (error) {
            console.error('Error loading events:', error);
        }
    }
    
    async loadStatistics() {
        try {
            const response = await fetch('/api/exhibitions/statistics');
            const stats = await response.json();
            
            if (document.getElementById('upcomingCount')) {
                document.getElementById('upcomingCount').textContent = stats.upcoming;
            }
            if (document.getElementById('ongoingCount')) {
                document.getElementById('ongoingCount').textContent = stats.ongoing;
            }
            if (document.getElementById('completedCount')) {
                document.getElementById('completedCount').textContent = stats.completed;
            }
            if (document.getElementById('totalCount')) {
                document.getElementById('totalCount').textContent = stats.total;
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
        }
    }
    
    async loadFeaturedExhibitions() {
        try {
            const response = await fetch('/api/exhibitions/featured');
            const featured = await response.json();
            
            const container = document.getElementById('featuredExhibitions');
            if (!container) return;
            
            let html = '';
            
            if (!featured || featured.length === 0) {
                html = `
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada pameran unggulan.
                        </div>
                    </div>
                `;
            } else {
                featured.forEach(exhibition => {
                    const startDate = new Date(exhibition.start_date);
                    const day = startDate.getDate();
                    const month = startDate.toLocaleDateString('id-ID', { month: 'short' });
                    const year = startDate.getFullYear();
                    
                    const categoryColor = this.getCategoryColor(exhibition.category);
                    
                    html += `
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <span class="badge rounded-pill mb-2" 
                                          style="background-color: ${categoryColor}">
                                        ${exhibition.category}
                                    </span>
                                    <h6 class="card-title fw-bold">${exhibition.title}</h6>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-person"></i> ${exhibition.artist_name}<br>
                                        <i class="bi bi-geo-alt"></i> ${exhibition.location}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="text-center">
                                            <div class="text-primary fw-bold">${day}</div>
                                            <div class="text-muted small">${month} ${year}</div>
                                        </div>
                                        <a href="/kalender/pameran/${exhibition.id}" 
                                           class="btn btn-sm btn-outline-primary">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            container.innerHTML = html;
        } catch (error) {
            console.error('Error loading featured exhibitions:', error);
        }
    }
    
    setupEventListeners() {
        // View toggle buttons
        const viewMonthBtn = document.getElementById('viewMonth');
        const viewWeekBtn = document.getElementById('viewWeek');
        const viewListBtn = document.getElementById('viewList');
        
        if (viewMonthBtn) {
            viewMonthBtn.addEventListener('click', () => {
                this.setView('dayGridMonth');
            });
        }
        
        if (viewWeekBtn) {
            viewWeekBtn.addEventListener('click', () => {
                this.setView('timeGridWeek');
            });
        }
        
        if (viewListBtn) {
            viewListBtn.addEventListener('click', () => {
                this.toggleListView();
            });
        }
        
        // Filter controls
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        const monthFilter = document.getElementById('monthFilter');
        
        if (categoryFilter) {
            categoryFilter.addEventListener('change', (e) => {
                this.filters.category = e.target.value;
                this.refreshCalendar();
            });
        }
        
        if (statusFilter) {
            statusFilter.addEventListener('change', (e) => {
                this.filters.status = e.target.value;
                this.refreshCalendar();
            });
        }
        
        if (monthFilter) {
            monthFilter.addEventListener('change', (e) => {
                this.filters.month = e.target.value;
                this.goToMonth(this.filters.month);
            });
        }
        
        // Apply filters button
        const applyFiltersBtn = document.getElementById('applyFiltersBtn');
        if (applyFiltersBtn) {
            applyFiltersBtn.addEventListener('click', () => {
                this.refreshCalendar();
            });
        }
    }
    
    setView(viewType) {
        if (!this.calendar) return;
        
        this.calendar.changeView(viewType);
        this.updateViewButtons(viewType);
        
        // Hide list view if showing
        const listView = document.getElementById('listView');
        const calendarView = document.getElementById('calendarView');
        if (listView && calendarView) {
            listView.classList.add('d-none');
            calendarView.style.display = 'block';
        }
    }
    
    updateViewButtons(activeView) {
        const buttons = ['viewMonth', 'viewWeek', 'viewList'];
        const viewMap = {
            'dayGridMonth': 'viewMonth',
            'timeGridWeek': 'viewWeek'
        };
        
        buttons.forEach(buttonId => {
            const button = document.getElementById(buttonId);
            if (!button) return;
            
            if (buttonId === viewMap[activeView] || 
                (activeView === 'list' && buttonId === 'viewList')) {
                button.classList.add('active');
                button.classList.remove('btn-outline-primary');
                button.classList.add('btn-primary');
            } else {
                button.classList.remove('active');
                button.classList.remove('btn-primary');
                button.classList.add('btn-outline-primary');
            }
        });
    }
    
    toggleListView() {
        const calendarView = document.getElementById('calendarView');
        const listView = document.getElementById('listView');
        
        if (!calendarView || !listView) return;
        
        if (listView.classList.contains('d-none')) {
            // Show list view
            calendarView.style.display = 'none';
            listView.classList.remove('d-none');
            this.loadListView();
            this.updateViewButtons('list');
        } else {
            // Show calendar view
            calendarView.style.display = 'block';
            listView.classList.add('d-none');
            this.setView('dayGridMonth');
        }
    }
    
    async loadListView() {
        try {
            const response = await fetch('/api/exhibitions/events');
            const events = await response.json();
            
            const eventList = document.getElementById('eventList');
            if (!eventList) return;
            
            let html = '';
            
            // Filter events
            const filteredEvents = events.filter(event => {
                const categoryMatch = this.filters.category === 'all' || 
                                     event.extendedProps.category === this.filters.category;
                const statusMatch = this.filters.status === 'all' || 
                                   event.extendedProps.status === this.filters.status;
                return categoryMatch && statusMatch;
            });
            
            if (filteredEvents.length === 0) {
                html = `
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Tidak ada pameran yang sesuai dengan filter.
                    </div>
                `;
            } else {
                filteredEvents.forEach(event => {
                    const startDate = new Date(event.start);
                    const endDate = new Date(event.end);
                    const dateRange = startDate.toLocaleDateString('id-ID') + 
                        (event.start !== event.end ? 
                         ' - ' + endDate.toLocaleDateString('id-ID') : '');
                    
                    const categoryColor = event.color;
                    
                    html += `
                        <div class="event-list-item mb-3" onclick="calendarApp.showEventModalById(${event.id})">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="event-date-badge">
                                        <i class="bi bi-calendar"></i> ${dateRange}
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <h6 class="mb-1">${event.title}</h6>
                                    <p class="mb-1 text-muted small">
                                        <i class="bi bi-person"></i> ${event.extendedProps.artist} | 
                                        <i class="bi bi-geo-alt"></i> ${event.extendedProps.location}
                                    </p>
                                </div>
                                <div class="col-md-2">
                                    <span class="event-category-badge" 
                                          style="background-color: ${categoryColor}">
                                        ${event.extendedProps.category}
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <span class="event-status-badge ${event.extendedProps.status}">
                                        ${event.extendedProps.status === 'upcoming' ? 'Akan Datang' : 
                                          event.extendedProps.status === 'ongoing' ? 'Berlangsung' : 'Selesai'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            eventList.innerHTML = html;
        } catch (error) {
            console.error('Error loading list view:', error);
        }
    }
    
    showEventModal(event) {
        const props = event.extendedProps;
        
        // Set modal content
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
        const capacityBar = document.getElementById('capacityBar');
        const capacityText = document.getElementById('capacityText');
        
        if (props.capacity && capacityBar && capacityText) {
            const percentage = Math.min(100, (props.registered / props.capacity) * 100);
            capacityBar.style.width = percentage + '%';
            capacityText.textContent = 
                `${props.registered} dari ${props.capacity} peserta`;
        } else if (capacityBar && capacityText) {
            capacityBar.style.display = 'none';
            capacityText.textContent = 'Kuota tidak terbatas';
        }
        
        // Register button
        const registerBtn = document.getElementById('registerBtn');
        if (registerBtn) {
            registerBtn.onclick = () => this.registerForEvent(event.id);
        }
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('eventModal'));
        modal.show();
    }
    
    showEventModalById(eventId) {
        const event = this.events.find(e => e.id === eventId);
        if (event) {
            const calendarEvent = {
                id: event.id,
                title: event.title,
                start: event.start,
                end: event.end,
                extendedProps: event.extendedProps
            };
            this.showEventModal(calendarEvent);
        }
    }
    
    async registerForEvent(eventId) {
        try {
            const response = await fetch(`/api/exhibitions/${eventId}/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('Pendaftaran berhasil!');
                this.loadStatistics();
                this.refreshCalendar();
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
                if (modal) {
                    modal.hide();
                }
            } else {
                alert('Pendaftaran gagal: ' + data.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    }
    
    refreshCalendar() {
        if (this.calendar) {
            this.calendar.refetchEvents();
        }
        
        // Refresh list view if active
        const listView = document.getElementById('listView');
        if (listView && !listView.classList.contains('d-none')) {
            this.loadListView();
        }
    }
    
    goToMonth(monthString) {
        if (!this.calendar) return;
        
        const [year, month] = monthString.split('-');
        const date = new Date(year, month - 1, 1);
        this.calendar.gotoDate(date);
    }
    
    getCategoryColor(category) {
        // PERBAIKAN: Ini JavaScript, bukan PHP match
        switch(category) {
            case 'lukisan':
                return '#3498db';
            case 'patung':
                return '#e74c3c';
            case 'fotografi':
                return '#2ecc71';
            case 'digital':
                return '#9b59b6';
            case 'instalasi':
                return '#f39c12';
            default:
                return '#95a5a6';
        }
    }
    
    setupRealtimeUpdates() {
        // Refresh data every 30 seconds
        setInterval(() => {
            this.loadStatistics();
            this.loadFeaturedExhibitions();
        }, 30000);
    }
}

// Global functions
function applyFilters() {
    if (window.calendarApp) {
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        
        if (categoryFilter) {
            window.calendarApp.filters.category = categoryFilter.value;
        }
        if (statusFilter) {
            window.calendarApp.filters.status = statusFilter.value;
        }
        
        window.calendarApp.refreshCalendar();
    }
}

function shareCalendar() {
    const url = window.location.href;
    const title = 'Kalender Pameran Seni Digital';
    
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Lihat kalender pameran seni terbaru!',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url)
            .then(() => alert('Link kalender berhasil disalin ke clipboard!'))
            .catch(() => prompt('Salin link berikut:', url));
    }
}

function shareEvent() {
    const url = window.location.href;
    const title = document.getElementById('modalTitle')?.textContent || 'Pameran Seni';
    
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Lihat pameran seni menarik ini!',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url)
            .then(() => alert('Link berhasil disalin ke clipboard!'))
            .catch(() => prompt('Salin link berikut:', url));
    }
}

// Initialize Calendar App when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.calendarApp = new CalendarApp();
});