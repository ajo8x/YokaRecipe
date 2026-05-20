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

document.addEventListener("DOMContentLoaded", function() {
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
