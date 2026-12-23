function togglePw() {
  const input = document.getElementById('reviewer-password');
  const icon = document.getElementById('pwIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = 'visibility_off';
  } else {
    input.type = 'password';
    icon.textContent = 'visibility';
  }
}