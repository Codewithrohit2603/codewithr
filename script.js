// BUTTON EFFECT

const buttons = document.querySelectorAll("button");

buttons.forEach(button => {

button.addEventListener("mouseenter", () => {
button.style.transform = "scale(1.08)";
});

button.addEventListener("mouseleave", () => {
button.style.transform = "scale(1)";
});

});

// SCROLL ANIMATION

window.addEventListener("scroll", () => {

const cards = document.querySelectorAll(".card");

cards.forEach(card => {

const top = card.getBoundingClientRect().top;

if(top < window.innerHeight - 100){

card.style.opacity = "1";
card.style.transform = "translateY(0)";
}

});

});