document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.issue-card[data-href]').forEach(function (card) {
    card.addEventListener('click', function () {
      var href = card.getAttribute('data-href');
      if (href) {
        window.location.href = href;
      }
    });
  });
});
