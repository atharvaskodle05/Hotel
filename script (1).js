// ===========================
// HERO IMAGE SLIDER
// ===========================

const slides = document.querySelectorAll(".slide");
let currentSlide = 0;

function changeSlide() {

    slides.forEach(slide => {
        slide.classList.remove("active");
    });

    currentSlide++;

    if (currentSlide >= slides.length) {
        currentSlide = 0;
    }

    slides[currentSlide].classList.add("active");
}

setInterval(changeSlide, 5000);


// ===========================
// TESTIMONIAL SLIDER
// ===========================

const track =
document.querySelector(".testimonial-track");

const cards =
document.querySelectorAll(".testimonial-card");

let index = 0;

function slideTestimonials(){

    const visibleCards = 3;

    index++;

    if(index > cards.length - visibleCards){
        index = 0;
    }

    track.style.transform =
        `translateX(-${index * 33.33}%)`;
}

setInterval(slideTestimonials,3000);

// ===========================
// MOBILE MENU
// ===========================

const menuBtn =
document.querySelector(".menu-btn");

const navbar =
document.querySelector(".navbar");

if(menuBtn){

    menuBtn.addEventListener("click", () => {

        navbar.classList.toggle("active");

    });

}


// ===========================
// CLOSE MENU WHEN LINK CLICKED
// ===========================

document.querySelectorAll(".navbar a")
.forEach(link => {

    link.addEventListener("click", () => {

        navbar.classList.remove("active");

    });

});


// ===========================
// HEADER SCROLL EFFECT
// ===========================

window.addEventListener("scroll", () => {

    const header =
    document.querySelector(".header");

    if(window.scrollY > 80){

        header.classList.add("scrolled");

    }
    else{

        header.classList.remove("scrolled");

    }

});


// ===========================
// OFFERS / MEMBERSHIP / CONTACT
// POPUP MODALS
// ===========================

function openModal(id){

    const modal =
    document.getElementById(id);

    if(modal){

        modal.style.display = "block";

    }

}

function closeModal(id){

    const modal =
    document.getElementById(id);

    if(modal){

        modal.style.display = "none";

    }

}


// ===========================
// CLOSE POPUP WHEN CLICKING
// OUTSIDE THE MODAL
// ===========================

window.addEventListener("click", function(event){

    document.querySelectorAll(".modal")
    .forEach(modal => {

        if(event.target === modal){

            modal.style.display = "none";

        }

    });

});


// ===========================
// FORM SUBMISSION MESSAGE
// ===========================

const leadForm =
document.querySelector(".lead-form");

if(leadForm){
   leadForm.addEventListener("submit", function(){

    alert("Thank you! Your inquiry has been submitted.");

});
   
}


// ===========================
// CONTACT MODAL FORM
// ===========================

const modalForms =
document.querySelectorAll(".modal form");

modalForms.forEach(form => {

    form.addEventListener("submit", function(e){

        e.preventDefault();

        alert(
            "Your message has been sent successfully."
        );

        form.reset();

        const parentModal =
        form.closest(".modal");

        if(parentModal){

            parentModal.style.display = "none";

        }

    });

});
//scroll animation

const observer = new IntersectionObserver((entries)=>{

entries.forEach(entry=>{

if(entry.isIntersecting){

entry.target.classList.add("show");

}

});

});

document.querySelectorAll(
".destination-card,.experience-card,.collection-large,.testimonial-card,.stat-box"
).forEach(el=>observer.observe(el));