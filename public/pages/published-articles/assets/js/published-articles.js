function filterCards(el, cat) {
  document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
  el.classList.add('active');

  const cards = document.querySelectorAll('.article-card');
  let count = 0;
  cards.forEach(card => {
    const match = cat === 'all' || card.dataset.cat.includes(cat);
    card.style.display = match ? '' : 'none';
    if (match) count++;
  });

  const rc = document.getElementById('resultCount');
  if (rc) rc.textContent = count + ' article' + (count !== 1 ? 's' : '');
}
