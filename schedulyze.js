// Toggle between student and professional forms
function showForm(type) {
    document.getElementById("studentForm").style.display = type === "student" ? "block" : "none";
    document.getElementById("professionalForm").style.display = type === "professional" ? "block" : "none";
}

// Add additional unit input fields
function addUnit() {
    const unitContainer = document.createElement("div");
    unitContainer.className = "unit-container";
    unitContainer.innerHTML = `
        <input type="text" name="unitName[]" placeholder="Unit Name" class="unitName" required>
        <input type="number" name="unitTime[]" placeholder="Time to Complete (in months)" class="unitTime" required>
        <button type="button" onclick="removeUnit(this)">Remove</button>
    `;
    document.getElementById("unitsContainer").appendChild(unitContainer);
}

// Function to remove a unit input set
function removeUnit(button) {
    const unitContainer = button.parentNode;
    unitContainer.parentNode.removeChild(unitContainer);
}

// Handle student activity form submission (for "Add Activity" button)
document.getElementById('studentActivityForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission

    const activityName = document.getElementById('studentActivityName').value;
    const category = document.getElementById('studentCategory').value;
    const time = document.getElementById('studentTime').value;
    const frequency = document.getElementById('studentFrequency').value;

    // Prepare form data for submission
    const formData = new FormData();
    formData.append('activityName', activityName);
    formData.append('category', category);
    formData.append('time', time);
    formData.append('frequency', frequency);

    // Send data to the PHP file using fetch API
    fetch('save_student_activity.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === "success") {
            const activitiesTable = document.getElementById('studentActivitiesList');
            const row = activitiesTable.insertRow();
            row.innerHTML = `
                <td>${activityName}</td>
                <td>${category}</td>
                <td>${time}</td>
                <td>${frequency}</td>
                <td><button type="button" onclick="removeActivity(this)">Remove</button></td>
            `;

            document.getElementById('studentActivityForm').reset(); // Reset the form after submission
        } else {
            alert("Failed to save activity. Server said: " + response);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Failed to send data.");
    });
});

// Function to remove an activity row
function removeActivity(button) {
    const row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
}

// Handle student registration form submission (for "Next" button)
document.getElementById('studentRegistrationForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission

    const formData = new FormData(this);

    // Send data to the PHP file using fetch API for student registration
    fetch('add_course_unit.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === "success") {
            alert('Registration successful!');
            window.location.href = "/schedulizer/display.html"; // Redirect to display page
        } else {
            alert("Registration failed. Server said: " + response);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Failed to send data.");
    });
});
