import './bootstrap';

import Alpine from 'alpinejs';

import Sortable from 'sortablejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('link-list');
    if (el) {
        Sortable.create(el, {
            animation: 150,
            onEnd: () => {
                const ids = Array.from(el.querySelectorAll('.link-item')).map(item => item.dataset.id);
                fetch('/links/reorder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ links: ids })
                });
            }
        });
    }
});
