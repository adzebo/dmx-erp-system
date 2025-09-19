<x-filament-panels::page>
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
        <style>
            .calendar-grid { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
            .calendar-grid > div { flex: 0 0 100%; height: 400px; }
            .multi-month .calendar-grid > div { flex: 0 0 30%; }
            @media (max-width: 1200px) { .multi-month .calendar-grid > div { flex: 0 0 48%; } }
            @media (max-width: 768px) { .multi-month .calendar-grid > div { flex: 0 0 100%; } }
        </style>
    @endpush

    {{-- Calendar range selector --}}
    <div style="max-width: 250px; margin: 20px 0;">
        <label for="calendar-range" class="block font-medium mb-2">Select Range:</label>
        <select id="calendar-range" class="w-full border-gray-300 rounded px-3 py-2">
            <option value="this-month">This month</option>
            <option value="last-month">Last month</option>
            <option value="next-month">Next month</option>
            <option value="past-2-months">This and past 2 months</option>
            <option value="next-2-months">This and next 2 months</option>
            <option value="two-before-after">This month ±2 months</option>
            <option value="this-year">This year</option>
            <option value="last-year">Last year</option>
            <option value="this-month-minus-11">This month - 11 months</option>
            <option value="this-month-plus-11">This month + 11 months</option>
            <option value="next-year">Next year</option>
        </select>
    </div>

    {{-- Calendar container --}}
    <div id="calendar-container" class="calendar-grid"></div>

    {{-- Filament modal --}}
    <x-filament::modal id="createTaskModal" width="lg">
        <x-slot name="heading">New Task</x-slot>
        {{ $this->form }}
        <x-slot name="footer">
            <x-filament::button wire:click="createTask">Save Task</x-filament::button>
        </x-slot>
    </x-filament::modal>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js" defer></script>
        <script>
            let lastClickTime = 0;
            const dblClickThreshold = 300;

            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('calendar-container');
                const select = document.getElementById('calendar-range');

                function formatLocalDate(date) {
                    const y = date.getFullYear();
                    const m = String(date.getMonth() + 1).padStart(2, '0');
                    const d = String(date.getDate()).padStart(2, '0');
                    return `${y}-${m}-${d}`;
                }

                function renderCalendars(range, events) {
                    container.innerHTML = '';
                    const now = new Date();
                    const monthsToRender = [];
                    let className = 'multi-month';

                    switch(range){
                        case 'this-month': monthsToRender.push(new Date(now.getFullYear(), now.getMonth(),1)); className=''; break;
                        case 'last-month': monthsToRender.push(new Date(now.getFullYear(), now.getMonth()-1,1)); className=''; break;
                        case 'next-month': monthsToRender.push(new Date(now.getFullYear(), now.getMonth()+1,1)); className=''; break;
                        case 'past-2-months': for(let i=0;i<=2;i++){ monthsToRender.push(new Date(now.getFullYear(), now.getMonth()-i,1)); } break;
                        case 'next-2-months': for(let i=0;i<=2;i++){ monthsToRender.push(new Date(now.getFullYear(), now.getMonth()+i,1)); } break;
                        case 'two-before-after': for(let i=-2;i<=2;i++){ monthsToRender.push(new Date(now.getFullYear(), now.getMonth()+i,1)); } break;
                        case 'this-year': for(let m=0;m<12;m++){ monthsToRender.push(new Date(now.getFullYear(),m,1)); } break;
                        case 'last-year': for(let m=0;m<12;m++){ monthsToRender.push(new Date(now.getFullYear()-1,m,1)); } break;
                        case 'this-month-minus-11': for(let i=0;i<12;i++){ monthsToRender.push(new Date(now.getFullYear(), now.getMonth()-i,1)); } break;
                        case 'this-month-plus-11': for(let i=0;i<12;i++){ monthsToRender.push(new Date(now.getFullYear(), now.getMonth()+i,1)); } break;
                        case 'next-year': for(let m=0;m<12;m++){ monthsToRender.push(new Date(now.getFullYear()+1,m,1)); } break;
                        default: monthsToRender.push(new Date(now.getFullYear(), now.getMonth(),1)); className=''; 
                    }

                    container.className = 'calendar-grid ' + className;

                    monthsToRender.forEach((monthDate,index) => {
                        const monthDiv = document.createElement('div');
                        monthDiv.id = 'calendar-' + index;
                        container.appendChild(monthDiv);

                        const calendar = new FullCalendar.Calendar(monthDiv, {
                            initialView: 'dayGridMonth',
                            initialDate: formatLocalDate(monthDate),
                            height: 500,
                            editable: true,
                            selectable: true,
                            selectMirror: true,
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                            },
                            events: events,
                            dayMaxEvents: true,
                            eventDisplay: 'block',

                            dateClick: function(info) {
                                const now = new Date().getTime();
                                if (now - lastClickTime < dblClickThreshold) {
                                    if (typeof @this !== 'undefined') {
                                        @this.set('taskData', {
                                            title: '',
                                            description: '',
                                            start_at: info.dateStr,
                                            due_at: info.dateStr
                                        });
                                    }
                                    window.dispatchEvent(new CustomEvent('open-modal', {
                                        detail: { id: 'createTaskModal' }
                                    }));
                                }
                                lastClickTime = now;
                            }
                        });

                        calendar.render();
                    });
                }

                // Initial render with PHP events
                renderCalendars(select.value, @json($events));

                // Re-render on range change
                select.addEventListener('change', function() {
                    renderCalendars(this.value, @json($events));
                });

                // Re-render after creating a new task
               Livewire.on('taskCreated', function() {
                    // Fetch latest events dynamically from Livewire
                    @this.call('getEvents').then(events => {
                        renderCalendars(select.value, events);
                    });
                });
            });
        </script>
    @endpush
</x-filament-panels::page>
