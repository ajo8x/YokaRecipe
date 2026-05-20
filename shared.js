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
