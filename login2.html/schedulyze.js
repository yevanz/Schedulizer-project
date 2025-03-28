function addUnit() {
            const container = document.createElement('div');
            container.className = 'unit-container';
            container.innerHTML = `
                <input type="text" placeholder="Unit Name" class="unitName" required>
                <input type="number" placeholder="Time to Complete (in months)" class="unitTime" required>
            `;
            document.getElementById('unitsContainer').appendChild(container);
        }

        function addActivity() {
            const container = document.createElement('div');
            container.className = 'activity-container';
            container.innerHTML = `
                <input type="text" placeholder="Activity Name" class="activityName" required>
                <input type="number" placeholder="Time Needed (in hours)" class="activityTime" required>
            `;
            document.getElementById('activitiesContainer').appendChild(container);
        }

        document.getElementById('registrationForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const title = document.getElementById('title').value;
            const courseType = document.getElementById('courseType').value;
            const startYear = document.getElementById('startYear').value;
            const endYear = document.getElementById('endYear').value;

            const units = Array.from(document.querySelectorAll('.unit-container')).map(unit => {
                return {
                    name: unit.querySelector('.unitName').value,
                    time: unit.querySelector('.unitTime').value
                };
            });

            const activities = Array.from(document.querySelectorAll('.activity-container')).map(activity => {
                return {
                    name: activity.querySelector('.activityName').value,
                    time: activity.querySelector('.activityTime').value
                };
            });

            let unitDetails = units.map(u => `${u.name} (${u.time} months)`).join(', ');
            let activityDetails = activities.map(a => `${a.name} (${a.time} hours)`).join(', ');

            const message = `
                Thank you for registering!
                Title: ${title}
                Course: ${courseType}
                Duration: ${startYear} - ${endYear}
                Units: ${unitDetails}
                Activities: ${activityDetails || 'None'}
            `;

            document.getElementById('message').innerText = message;
        });