import Sortable from 'sortablejs';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function updatePriorityBadges(list) {
    list.querySelectorAll('.task-item').forEach((item, index) => {
        const badge = item.querySelector('.priority-badge');

        if (badge) {
            badge.textContent = `#${index + 1}`;
        }
    });
}

async function persistOrder(list) {
    const status = document.getElementById('reorder-status');
    const order = [...list.querySelectorAll('.task-item')].map((item) => Number(item.dataset.id));

    if (status) {
        status.classList.remove('hidden');
        status.textContent = 'Saving order…';
    }

    const response = await fetch(list.dataset.reorderUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({
            project_id: Number(list.dataset.projectId),
            order,
        }),
    });

    if (!response.ok) {
        if (status) {
            status.textContent = 'Could not save order. Please refresh and try again.';
        }

        return;
    }

    if (status) {
        status.textContent = 'Order saved.';
    }
}

const taskList = document.getElementById('task-list');

if (taskList) {
    Sortable.create(taskList, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'task-ghost',
        onEnd: () => {
            updatePriorityBadges(taskList);
            persistOrder(taskList);
        },
    });
}
