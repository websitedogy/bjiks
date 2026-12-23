(function () {
    const input = document.querySelector('.search-box input[name="search"]');
    if (!input) return;
    let timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            input.form.submit();
        }, 450);
    });
})();
