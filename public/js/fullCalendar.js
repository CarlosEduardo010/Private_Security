document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const agendaList = document.getElementById('agenda-list');

    if (!calendarEl || typeof FullCalendar === 'undefined') {
        return;
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek',
        },
        events: '/api/eventos',
        eventClassNames: function () {
            return ['rounded-lg', 'border-0', 'shadow-sm', 'font-bold', 'text-[10px]'];
        },
        loading: function (isLoading) {
            if (!isLoading) {
                updateAgenda(calendar.getEvents());
            }
        },
        eventClick: function (info) {
            window.dispatchEvent(new CustomEvent('open-view-modal', { detail: info.event }));
        },
    });

    calendar.render();

    function updateAgenda(events) {
        if (!agendaList) {
            return;
        }

        agendaList.innerHTML = '';

        const sortedEvents = events
            .filter((e) => e.start && e.start >= new Date())
            .sort((a, b) => a.start - b.start)
            .slice(0, 5);

        if (sortedEvents.length === 0) {
            agendaList.innerHTML = '<p class="text-[10px] text-slate-400 italic">No hay eventos proximos.</p>';
            return;
        }

        sortedEvents.forEach((event) => {
            const dateStr = event.start.toLocaleDateString('es-ES', {
                weekday: 'short',
                day: 'numeric',
                month: 'short',
            });

            const item = document.createElement('div');
            item.className = 'p-4 bg-white rounded-2xl shadow-sm agenda-item';
            item.style.borderLeftColor = event.backgroundColor || '#e2e8f0';

            item.innerHTML = `
                <p class="text-[10px] font-black uppercase" style="color: ${event.backgroundColor}">${event.extendedProps.etiqueta || 'Evento'}</p>
                <h4 class="text-xs font-bold text-slate-800 mt-1">${event.title}</h4>
                <p class="text-[10px] text-slate-400 mt-2 italic">
                    <i class="far fa-calendar-alt mr-1"></i> ${dateStr}
                </p>
            `;

            agendaList.appendChild(item);
        });
    }
});
