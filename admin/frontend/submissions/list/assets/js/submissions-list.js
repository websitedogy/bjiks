function openAssignModal(manuscriptId) {
    document.getElementById('manuscriptId').value = manuscriptId;
    document.getElementById('assignModal').classList.add('show');
}
function closeAssignModal() {
    document.getElementById('assignModal').classList.remove('show');
}

document.querySelectorAll('.btn-copy-link').forEach(function(btn) {
    btn.addEventListener('click', async function() {
        const url = btn.getAttribute('data-copy-url') || '';
        if (!url) return;

        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(url);
            } else {
                const input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
            }
            btn.classList.add('copied');
            const icon = btn.querySelector('.material-icons');
            if (icon) icon.textContent = 'check';
            setTimeout(function() {
                btn.classList.remove('copied');
                if (icon) icon.textContent = 'content_copy';
            }, 1500);
        } catch (err) {
            prompt('Copy this reviewer link:', url);
        }
    });
});
const deadlineInput = document.getElementById('deadline');
if (deadlineInput) {
    const defaultDate = new Date();
    defaultDate.setDate(defaultDate.getDate() + 14);
    deadlineInput.value = defaultDate.toISOString().split('T')[0];
}
