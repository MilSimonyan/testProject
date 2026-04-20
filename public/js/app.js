document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('task-list');

    new Sortable(list, {
        animation: 150,
        ghostClass: 'dragging',

        onEnd: async function () {
            const items = [...list.children];

            items.forEach((el, index) => {
                const priorityEl = el.querySelector('.priority');
                if (priorityEl) {
                    priorityEl.innerText = '#' + (index + 1);
                }
            });

            const ids = items.map(el => el.dataset.id);

            try {
                const res = await fetch('/tasks/reorder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ tasks: ids })
                });

                if (!res.ok) {
                    console.error('Reorder failed');
                }
            } catch (err) {
                console.error('Error:', err);
            }
        }
    });
});
