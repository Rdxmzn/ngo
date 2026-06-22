document.addEventListener('DOMContentLoaded', function(){

const btn = document.getElementById('mobile-menu-btn');

const menu = document.getElementById('main-navigation');

btn.addEventListener('click', function(){

menu.classList.toggle('active');

});

});
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {

const updateCounter = () => {

const target = +counter.getAttribute('data-count');

const count = +counter.innerText;

const increment = target / 100;

if(count < target){

counter.innerText = Math.ceil(count + increment);

setTimeout(updateCounter,20);

}else{

counter.innerText = target;

}

};

updateCounter();

});