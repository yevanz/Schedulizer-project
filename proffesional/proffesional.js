function selectCategory(category) {
    if (category === 'professional') {
        document.getElementById('professionalForm').classList.remove('hidden');
    }
}

function addActivity() {
    let activityName = document.getElementById('activityName').value;
    let category = document.getElementById('activityCategory').value;
    let dailyTime = document.getElementById('dailyTime').value;
    let frequency = document.getElementById('frequency').value;

    if (!activityName || !dailyTime) {
        alert('Please fill in all fields.');
        return;
    }

    let table = document.getElementById('activityTable');
    let row = table.insertRow();

    row.innerHTML = `<td>${activityName}</td>
                     <td>${category}</td>
                     <td>${dailyTime}</td>
                     <td>${frequency}</td>
                     <td><button onclick="removeActivity(this)">Remove</button></td>`;

    document.getElementById('activityName').value = '';
    document.getElementById('dailyTime').value = '';
}

function removeActivity(button) {
    let row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
}

function submitRegistration() {
    alert('Planned by Algorithm Allies @2025. Your registered units and activities will be displayed.');
    window.location.href = 'dashboard.html'; // Redirect to dashboard page after submission
}
