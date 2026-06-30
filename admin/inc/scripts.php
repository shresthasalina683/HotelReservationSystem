<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function alert(type, msg) {
    let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
    let element = document.createElement('div');
    
    element.innerHTML = `
        <div class="alert ${bs_class} alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">${msg}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    document.body.append(element);
    
    // AUTO-DISMISS AFTER 3 SECONDS - THIS IS THE FUNCTION YOU NEED
    setTimeout(() => {
        let alert = document.querySelector('.custom-alert');
        if (alert) {
            // Fade out animation
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            
            // Remove after fade out
            setTimeout(() => {
                alert.remove();
            }, 500);
        }
    }, 3000); // 3000ms = 3 seconds
}
</script>