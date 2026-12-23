// Search functionality
        document.querySelector('.search-box input')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = '?search=' + encodeURIComponent(this.value);
            }
        });
