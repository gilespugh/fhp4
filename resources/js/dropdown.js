const dropdown = document.querySelector('#dropdownButton');
console.log(dropdown);
const menu = document.querySelector('#dropdown');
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