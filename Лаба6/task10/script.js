function startSailing() {
  let boat = document.getElementById('boat');
  let btn = document.getElementById('shipBtn');

  btn.textContent = 'Поплыли!';

  boat.classList.add('sail');
}
