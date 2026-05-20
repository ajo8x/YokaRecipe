function submitProfileUpdate(event) {
    event.preventDefault(); 
    
    const btn = document.getElementById('saveProfileBtn');
    if (btn) {
        btn.innerText = "Saving Changes...";
        btn.disabled = true;
    }

    const formData = new FormData();
    formData.append('action', 'update_profile');
    formData.append('full_name', document.getElementById('edit_name').value);
    formData.append('email', document.getElementById('edit_email').value);
    formData.append('password', document.getElementById('edit_password').value);
    
    const photoInput = document.getElementById('edit_photo_file');
    if (photoInput && photoInput.files.length > 0) {
        formData.append('profile_photo_file', photoInput.files[0]);
    }

    fetch('action.php', {
        method: 'POST',
        body: formData 
    })
    .then(response => response.json())
    .then(res => {
        if(res.status === 'success') {
            location.reload(); 
        } else {
            alert(res.message);
            if (btn) { btn.innerText = "Save Changes"; btn.disabled = false; }
        }
    })
    .catch(error => {
        console.error("Upload Error:", error);
        alert("Critical Error: Could not connect to server.");
        if (btn) { btn.innerText = "Save Changes"; btn.disabled = false; }
    });
}

function dismissReport(reportId) {
    if (confirm("Are you sure you want to acknowledge this report?")) {
        sendAction({ action: 'dismiss_report', report_id: reportId })
            .then(res => {
                if (res.status === 'success') { 
                    location.reload(); 
                } else { 
                    alert(res.message); 
                }
            });
    }
}
