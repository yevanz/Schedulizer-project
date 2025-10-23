document.addEventListener('DOMContentLoaded', function () {
    fetch('fetch_schedule.php')
        .then(res => res.json())
        .then(data => {
            const tableBody = document.getElementById('schedule-table');

            if (data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="6">No schedule found.</td></tr>';
                return;
            }

            data.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.category || '-'}</td>
                    <td>${item.activity_name || '-'}</td>
                    <td>${item.date || '-'}</td>
                    <td>${item.time_allocated || '-'}</td>
                    <td>${item.status || 'pending'}</td>
                    <td>
                        <button onclick="markComplete(${item.id})">✔</button>
                        <button onclick="deleteTask(${item.id})">✖</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        })
        .catch(err => {
            console.error("Error fetching schedule:", err);
        });
});

function markComplete(id) {
    fetch('update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    }).then(() => location.reload());
}

function deleteTask(id) {
    fetch('update_task.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    }).then(() => location.reload());
}
