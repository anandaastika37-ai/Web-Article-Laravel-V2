const humbergerMenu = document.getElementById('menu');
const humbergerIcon = document.querySelector('#menu i');
const navbar = document.getElementById('navbarMobile');

function navbarOpen(){
    navbar.classList.toggle('hidden')
    navbar.classList.toggle('flex')
    if (navbar.classList.contains('flex')){
        humbergerIcon.classList.replace('fa-bars' , 'fa-xmark')
    }else if(navbar.classList.contains('hidden')){
        humbergerIcon.classList.replace('fa-xmark' , 'fa-bars')
    }

}

humbergerMenu.addEventListener('click' , navbarOpen)
