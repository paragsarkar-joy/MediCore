document.getElementById("appointmentForm").addEventListener("submit", async function(event) {
    event.preventDefault();
    const message = document.getElementById("appointmentMessage");
    const department = document.getElementById("department").value;
    const doctor = document.getElementById("doctor").value;
    const date = document.getElementById("appointmentDate").value;
    const time = document.getElementById("appointmentTime").value;
    const reason = document.getElementById("reason").value.trim();
    const today = new Date(); today.setHours(0,0,0,0);
    if (!department || !doctor || !date || !time || !reason) {
        message.style.color="red"; message.textContent="Please fill in all fields."; return;
    }
    if (new Date(date+"T00:00:00") < today) {
        message.style.color="red"; message.textContent="Please select today or a future date."; return;
    }
    if (reason.length > 1000) {
        message.style.color="red"; message.textContent="Reason must be 1000 characters or fewer."; return;
    }
    try {
        const response = await fetch("backend/api.php?action=book", {
            method:"POST", headers:{"Content-Type":"application/json"},
            credentials:"same-origin", body:JSON.stringify({department,doctor,date,time,reason})
        });
        const result=await response.json();
        if(!response.ok || !result.success) throw new Error(result.message);
        message.style.color="green"; message.textContent=result.message;
        document.getElementById("appointmentForm").reset();
    } catch(error) {
        message.style.color="red";
        message.textContent=error.message || "Unable to book appointment. Please log in again.";
    }
});
async function goDashboard(){
    // A receptionist also books from this page
    const response = await fetch("backend/session-status.php", {credentials:"same-origin"});
    const session = await response.json();
    window.location.href = session.role === "receptionist"
        ? "receptionist-dashboard.html" : "dashboard.php";
}
