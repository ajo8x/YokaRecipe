function addField(wrapperId, inputName, placeholder) {
    const wrapper = document.getElementById(wrapperId);
    const input = document.createElement('input');
    input.type = 'text'; 
    input.name = inputName; 
    input.placeholder = placeholder; 
    input.required = true; 
    input.className = 'dynamic-input';
    wrapper.appendChild(input);
}

function addTextarea(wrapperId, inputName, placeholder) {
    const wrapper = document.getElementById(wrapperId);
    const input = document.createElement('textarea');
    input.name = inputName; 
    input.rows = 2; 
    input.placeholder = placeholder; 
    input.required = true; 
    input.className = 'dynamic-input'; 
    input.style.resize = 'vertical';
    wrapper.appendChild(input);
}

document.addEventListener("DOMContentLoaded", function() {
    const photoInput = document.getElementById('recipe_photo');
    if (photoInput) {
        photoInput.addEventListener('change', function() {
            if(this.files.length > 0) {
                document.getElementById('file-name-display').innerText = "Selected: " + this.files[0].name;
                document.getElementById('file-name-display').style.color = "var(--primary)";
            }
        });
    }
});
