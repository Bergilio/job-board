document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.querySelectorAll('.modal form').forEach(form => {
        form.addEventListener('submit', function(e) {
            // Let the browser handle the CV upload naturally
            if (this.id === 'cvUploadForm') {
                return; 
            }

            e.preventDefault(); 
            
            // --- FIX FOR DUPLICATES: Disable button immediately ---
            const submitBtn = this.querySelector('[type="submit"]');
            if (submitBtn.disabled) return; // Prevent double execution
            
            submitBtn.disabled = true;
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

            const actionUrl = this.action;
            const formData = new FormData(this);
            const modalId = this.closest('.modal').id;

            // Clear previous errors
            this.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            this.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            fetch(actionUrl, {
                method: 'POST',
                body: new URLSearchParams(formData),
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => {
                if (response.status === 422) {
                    return response.json().then(data => { throw data.errors; });
                }
                if (!response.ok) throw new Error(`Error ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Success: reload to show new data
                    window.location.reload(); 
                }
            })
            .catch(errors => {
                // Re-enable button on error so the user can fix the input
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;

                if (typeof errors === 'object') {
                    displayValidationErrors(form, errors);
                } else {
                    alert('An unexpected error occurred. Please try again.');
                }
            });
        });
    });

    document.querySelectorAll('.delete-item-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const deleteUrl = this.dataset.deleteUrl;
            let rowElement = this.closest('[data-item-row]');

            if (confirm('Are you sure you want to remove it?')) {
                deleteItem(deleteUrl, rowElement);
            }
        });
    });

    function deleteItem(url, element) {
        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Failure on deletion.');
            return response.json();
        })
        .then(data => {
            if (data.success && element) {
                element.remove();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('It was not possible to remove the item.');
        });
    }

    function displayValidationErrors(form, errors) {
        Object.keys(errors).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const feedback = document.createElement('div');
                feedback.classList.add('invalid-feedback');
                feedback.innerText = errors[key][0];
                input.parentNode.appendChild(feedback);
            }
        });
    }
});