document.addEventListener("DOMContentLoaded", function() {
    const themeToggleBtn = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark') {
        document.body.classList.add('dark-theme');
        if (themeToggleBtn) themeToggleBtn.innerHTML = '☀️ Light Theme';
    } else {
        document.body.classList.remove('dark-theme');
        if (themeToggleBtn) themeToggleBtn.innerHTML = '🌙 Dark Theme';
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function(e) {
            e.preventDefault(); 
            e.stopPropagation(); 
            document.body.classList.toggle('dark-theme');
            if (document.body.classList.contains('dark-theme')) {
                localStorage.setItem('theme', 'dark');
                this.innerHTML = '☀️ Light Theme';
            } else {
                localStorage.setItem('theme', 'light');
                this.innerHTML = '🌙 Dark Theme';
            }
        });
    }

    let searchInput = document.getElementById("navRecipeSearch");
    let searchResults = document.getElementById("navSearchResults");

    if (searchInput) {
        searchInput.addEventListener("keyup", function() {
            let query = this.value.trim();
            if (query.length > 1) {
                fetch('search.php?q=' + encodeURIComponent(query))
                    .then(response => response.text()) 
                    .then(data => {
                        searchResults.style.display = "block";
                        searchResults.innerHTML = data; 
                    });
            } else {
                searchResults.style.display = "none";
                searchResults.innerHTML = "";
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && searchResults && !searchResults.contains(e.target)) {
                searchResults.style.display = "none";
            }
        });
    }

    if (document.getElementsByClassName("hero-slide").length > 0) {
        showSlides(slideIndex);
        setInterval(function() { changeSlide(1); }, 5000); 
    }

    const stars = document.querySelectorAll('.rating-system .star');
    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const recipeId = this.getAttribute('data-recipe-id');

                stars.forEach(s => s.classList.remove('active'));
                this.classList.add('active'); 

                sendAction({ action: 'submit_rating', recipe_id: recipeId, rating_value: value });
            });
        });
    }
});

async function sendAction(payload) {
    try {
        const response = await fetch('action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        return await response.json();
    } catch (error) {
        console.error("AJAX Error:", error);
        return { status: 'error', message: 'Critical Error' };
    }
}

let slideIndex = 1;
function changeSlide(n) { showSlides(slideIndex += n); }
function setSlide(n) { showSlides(slideIndex = n); }

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("hero-slide");
    let dots = document.getElementsByClassName("dot");
    if (!slides.length) return;
    if (n > slides.length) {slideIndex = 1}    
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
    for (i = 0; i < dots.length; i++) { dots[i].className = dots[i].className.replace(" active", ""); }
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
}

function toggleFavorite(recipeId) {
    sendAction({ action: 'save_favorite', recipe_id: recipeId })
        .then(res => {
            if (res.status === 'success') {
                const btn = document.getElementById('favoriteBtn');
                const heart = document.getElementById('heartIcon');
                
                if (res.action === 'added') {
                    btn.style.background = 'var(--primary)';
                    btn.style.borderColor = 'var(--primary)';
                    heart.innerHTML = '❤️';
                } else if (res.action === 'removed') {
                    btn.style.background = 'rgba(255,255,255,0.2)';
                    btn.style.borderColor = 'white';
                    heart.innerHTML = '🤍';
                }
            }
        });
}

function submitComment(event, recipeId) {
    event.preventDefault(); 
    const commentInput = document.getElementById('commentText');
    const commentText = commentInput.value;

    if (commentText.trim() === '') return;

    const btn = document.getElementById('commentSubmitBtn');
    btn.innerText = "Posting...";
    btn.disabled = true;

    sendAction({ action: 'add_comment', recipe_id: recipeId, comment_text: commentText })
        .then(res => {
            if (res.status === 'success') {
                location.reload(); 
            } else {
                alert("Error: " + res.message); 
                btn.innerText = "Post Review";
                btn.disabled = false;
            }
        });
}

function deleteRecipe(recipeId, redirectUrl = '') {
    if (confirm("Are you sure you want to permanently delete this recipe? This action cannot be undone.")) {
        sendAction({ action: 'delete_recipe', recipe_id: recipeId })
            .then(res => {
                if (res.status === 'success') {
                    if (redirectUrl) {
                        window.location.href = redirectUrl;
                    } else {
                        location.reload();
                    }
                } else {
                    alert(res.message);
                }
            });
    }
}

function deleteComment(commentId) {
    if (confirm("Are you sure you want to delete this comment?")) {
        sendAction({ action: 'delete_comment', comment_id: commentId })
            .then(res => {
                if (res.status === 'success') {
                    location.reload(); 
                } else {
                    alert(res.message);
                }
            });
    }
}
function openReportModal(recipeId) {
    const modal = document.getElementById('reportModal');
    if (modal) {
        modal.style.display = 'flex';
        document.getElementById('reportRecipeId').value = recipeId;
    }
}
function closeReportModal() {
    const modal = document.getElementById('reportModal');
    if (modal) {
        modal.style.display = 'none';
        document.getElementById('reportReason').value = ''; 
    }
}
function submitCustomReport(event) {
    event.preventDefault();
    const recipeId = document.getElementById('reportRecipeId').value;
    const reason = document.getElementById('reportReason').value;

    sendAction({ action: 'report_recipe', recipe_id: recipeId, report_reason: reason })
        .then(res => {
            if (res.status === 'success') {
                alert("Thank you! The author has been notified."); 
                closeReportModal();
            } else {
                alert("Error: " + res.message);
            }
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