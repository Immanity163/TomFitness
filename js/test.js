const navToggle = document.getElementById("navToggle");
const mobileMenu = document.getElementById("mobileMenu");
const closeMenu = document.getElementById("closeMenu");

  if (mobileMenu) {
    const links = mobileMenu.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
      });
    });
  }

navToggle.addEventListener("click", () => {
  mobileMenu.classList.remove("hidden");
  navToggle.classList.add("hidden"); 
  document.body.style.overflow = 'hidden'; 
});

closeMenu.addEventListener("click", () => {
  mobileMenu.classList.add("hidden");
  navToggle.classList.remove("hidden"); 
  document.body.style.overflow = ''; 
});

const menuLinks = mobileMenu.querySelectorAll('a'); // Все якорные ссылки внутри меню
menuLinks.forEach(link => {
  link.addEventListener('click', () => {
    mobileMenu.classList.add("hidden");
    navToggle.classList.remove("hidden");
    document.body.style.overflow = '';
  });
});

document.getElementById('submitButton').addEventListener('click', function (event) {
  const checkbox = document.getElementById('termsCheckbox');
  if (!checkbox.checked) {
    event.preventDefault(); 
    alert('Please agree to the terms and conditions before submitting.');
  } else {
  }
	
	
	
});


