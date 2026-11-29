
<?php
require_once "admin_authentication.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>AJAX Event Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #1d3557;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #1d3557;
            color: white;
            border: none;
            padding: 10px 15px;
            margin: 5px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn {
            background: #dc2626;
        }

        .cancel-btn {
            background: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        #message {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Event Management - Fetch API</h2>

    <h3 id="formTitle">Add New Event</h3>

    <form id="eventForm">

        <input type="hidden" id="event_id">

        <label>Event Name</label>
        <input type="text" id="event_name" required>

        <label>Event Date</label>
        <input type="date" id="event_date" required>

        <label>Description</label>
        <textarea id="description" rows="4" required></textarea>

        <button type="submit" id="submitBtn">Add Event</button>

        <button type="button" id="cancelBtn" class="cancel-btn" hidden>
            Cancel Edit
        </button>

    </form>

    <p id="message" role="status" aria-live="polite"></p>

    <h3>All Events</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="eventTable">
            <tr>
                <td colspan="5">Loading events...</td>
            </tr>
        </tbody>
    </table>

    <p><a href="events.php">Back to Event Management</a></p>

</div>

<script>

const apiURL = "api/events_api.php";

const eventForm = document.getElementById("eventForm");
const eventTable = document.getElementById("eventTable");
const message = document.getElementById("message");
const submitBtn = document.getElementById("submitBtn");
const cancelBtn = document.getElementById("cancelBtn");

function showMessage(text) {
    message.textContent = text;
}

async function loadEvents() {

    try {
        const response = await fetch(apiURL);
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load events.");
        }

        eventTable.replaceChildren();

        if (data.events.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 5;
            cell.textContent = "No events found.";

            row.appendChild(cell);
            eventTable.appendChild(row);
            return;
        }

        data.events.forEach(event => {

            const row = document.createElement("tr");

            const idCell = document.createElement("td");
            idCell.textContent = event.event_id;

            const nameCell = document.createElement("td");
            nameCell.textContent = event.event_name;

            const dateCell = document.createElement("td");
            dateCell.textContent = event.event_date;

            const descriptionCell = document.createElement("td");
            descriptionCell.textContent = event.description;

            const actionCell = document.createElement("td");

            const editButton = document.createElement("button");
            editButton.textContent = "Edit";
            editButton.addEventListener("click", () => editEvent(event));

            const deleteButton = document.createElement("button");
            deleteButton.textContent = "Delete";
            deleteButton.className = "delete-btn";
            deleteButton.addEventListener("click", () => deleteEvent(event.event_id));

            actionCell.append(editButton, deleteButton);

            row.append(
                idCell,
                nameCell,
                dateCell,
                descriptionCell,
                actionCell
            );

            eventTable.appendChild(row);
        });

    } catch (error) {
        showMessage(error.message);
    }
}

// ADD AND UPDATE EVENT
eventForm.addEventListener("submit", async function(e) {

    e.preventDefault();

    const eventId = document.getElementById("event_id").value;

    const eventData = {
        event_name: document.getElementById("event_name").value.trim(),
        event_date: document.getElementById("event_date").value,
        description: document.getElementById("description").value.trim()
    };

    const method = eventId ? "PUT" : "POST";

    if (eventId) {
        eventData.event_id = eventId;
    }

    try {

        const response = await fetch(apiURL, {
            method: method,
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(eventData)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Operation failed.");
        }

        showMessage(data.message);

        eventForm.reset();
        resetForm();

        await loadEvents();

    } catch (error) {
        showMessage(error.message);
    }
});

// EDIT EVENT
function editEvent(event) {

    document.getElementById("event_id").value = event.event_id;
    document.getElementById("event_name").value = event.event_name;
    document.getElementById("event_date").value = event.event_date;
    document.getElementById("description").value = event.description;

    document.getElementById("formTitle").textContent = "Update Event";
    submitBtn.textContent = "Update Event";
    cancelBtn.hidden = false;

    window.scrollTo({ top: 0, behavior: "smooth" });
}

// DELETE EVENT
async function deleteEvent(id) {

    if (!confirm("Are you sure you want to delete this event?")) {
        return;
    }

    try {

        const response = await fetch(apiURL, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                event_id: id
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to delete event.");
        }

        showMessage(data.message);

        resetForm();
        await loadEvents();

    } catch (error) {
        showMessage(error.message);
    }
}

// RESET FORM
function resetForm() {

    document.getElementById("event_id").value = "";

    document.getElementById("formTitle").textContent = "Add New Event";

    submitBtn.textContent = "Add Event";

    cancelBtn.hidden = true;
}

cancelBtn.addEventListener("click", function() {

    eventForm.reset();
    resetForm();
    showMessage("");

});

// LOAD EVENTS WHEN PAGE OPENS
loadEvents();

</script>

</body>
</html>
