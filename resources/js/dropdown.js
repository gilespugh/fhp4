const dropdown = document.querySelector('#down_chevron');
console.log(dropdown);
const menu = document.querySelector('#menu');
console.log(menu);

dropdown.addEventListener('click', (e) => {
  if (menu.classList.contains('hidden')) {
    alert("contained hidden, now removed")
    menu.classList.remove('hidden');
  } else {
    menu.classList.add('hidden');
    alert("hidden added")
  }
});