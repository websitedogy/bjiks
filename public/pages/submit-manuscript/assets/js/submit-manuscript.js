function toggleCheck(item) {
  item.classList.toggle('checked');
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.checklist-item[data-check]').forEach(function (item) {
    item.addEventListener('click', function () {
      toggleCheck(item);
    });
  });
});
