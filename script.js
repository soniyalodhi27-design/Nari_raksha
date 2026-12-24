
/*==========================================
    WOMEN SAFETY SYSTEM
    script.js
==========================================*/

// ========================================
// PROFESSIONAL LOADER
// ========================================

window.addEventListener("load", function () {

    const loader = document.getElementById("loader");

    if (!loader) {
        return;
    }

    // Loader minimum 2 seconds rahega
    setTimeout(function () {

        loader.classList.add("loader-hide");

        // Fade animation complete hone ke baad remove
        setTimeout(function () {

            loader.style.display = "none";

        }, 600);

    }, 2000);

});

// ===============================
// AOS Animation
// ===============================

AOS.init({

    duration:1000,

    once:true,

    easing:"ease-in-out"

});


// ===============================
// Sticky Navbar
// ===============================

window.addEventListener("scroll",function(){

    const navbar=document.querySelector(".navbar");

    if(window.scrollY>50){

        navbar.classList.add("shadow");

    }

    else{

        navbar.classList.remove("shadow");

    }

});


// ===============================
// Smooth Scroll
// ===============================

document.querySelectorAll('a[href^="#"]').forEach(anchor=>{

anchor.addEventListener("click",function(e){

e.preventDefault();

document.querySelector(this.getAttribute("href")).scrollIntoView({

behavior:"smooth"

});

});

});


// ===============================
// Counter Animation
// ===============================

const counters=document.querySelectorAll(".counter");

const speed=200;

counters.forEach(counter=>{

const update=()=>{

const target=+counter.getAttribute("data-target");

const count=+counter.innerText;

const increment=target/speed;

if(count<target){

counter.innerText=Math.ceil(count+increment);

setTimeout(update,10);

}

else{

counter.innerText=target;

}

};

update();

});


// ===============================
// Hero Image Animation
// ===============================

const heroImage=document.querySelector(".hero-image");

window.addEventListener("mousemove",(e)=>{

let x=(window.innerWidth/2-e.pageX)/40;

let y=(window.innerHeight/2-e.pageY)/40;

heroImage.style.transform="translateX("+x+"px) translateY("+y+"px)";

});


// ===============================
// Button Ripple Effect
// ===============================

const buttons=document.querySelectorAll(".btn");

buttons.forEach(btn=>{

btn.addEventListener("click",function(e){

let x=e.clientX-e.target.offsetLeft;

let y=e.clientY-e.target.offsetTop;

let ripple=document.createElement("span");

ripple.style.left=x+"px";

ripple.style.top=y+"px";

ripple.classList.add("ripple");

this.appendChild(ripple);

setTimeout(()=>{

ripple.remove();

},600);

});

});
/*==========================================
        Scroll To Top Button
==========================================*/

const scrollBtn = document.createElement("button");

scrollBtn.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';

scrollBtn.id = "scrollTop";

document.body.appendChild(scrollBtn);

scrollBtn.style.cssText = `
position:fixed;
bottom:20px;
right:20px;
width:50px;
height:50px;
border:none;
border-radius:50%;
background:#ff2e63;
color:#fff;
font-size:20px;
cursor:pointer;
display:none;
z-index:9999;
box-shadow:0 8px 20px rgba(0,0,0,.3);
transition:.3s;
`;

window.addEventListener("scroll",()=>{

if(window.scrollY>300){

scrollBtn.style.display="block";

}else{

scrollBtn.style.display="none";

}

});

scrollBtn.addEventListener("click",()=>{

window.scrollTo({

top:0,

behavior:"smooth"

});

});


/*==========================================
        Active Navbar
==========================================*/

const navLinks=document.querySelectorAll(".nav-link");

navLinks.forEach(link=>{

link.addEventListener("click",function(){

navLinks.forEach(item=>{

item.classList.remove("active");

});

this.classList.add("active");

});

});


/*==========================================
        Contact Form Validation
==========================================*/

const contactForm=document.querySelector("form");

if(contactForm){

contactForm.addEventListener("submit",function(e){

const inputs=this.querySelectorAll("input, textarea");

let valid=true;

inputs.forEach(input=>{

if(input.value.trim()===""){

valid=false;

input.style.border="2px solid red";

}else{

input.style.border="1px solid #ddd";

}

});

if(!valid){

e.preventDefault();

alert("Please fill all fields.");

}

});

}


/*==========================================
        Live Time
==========================================*/

function updateClock(){

const clock=document.getElementById("liveTime");

if(clock){

const now=new Date();

clock.innerHTML=now.toLocaleTimeString();

}

}

setInterval(updateClock,1000);


/*==========================================
        Emergency Card Hover
==========================================*/

const cards=document.querySelectorAll(".feature-card");

cards.forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.transform="translateY(-10px) scale(1.03)";

});

card.addEventListener("mouseleave",()=>{

card.style.transform="translateY(0px) scale(1)";

});

});


/*==========================================
        Hero Text Animation
==========================================*/

const heroTitle=document.querySelector(".hero-left h1");

if(heroTitle){

heroTitle.style.opacity="0";

heroTitle.style.transform="translateY(40px)";

setTimeout(()=>{

heroTitle.style.transition="1s";

heroTitle.style.opacity="1";

heroTitle.style.transform="translateY(0)";

},300);

}


/*==========================================
        Button Hover Animation
==========================================*/

document.querySelectorAll(".btn").forEach(btn=>{

btn.addEventListener("mouseenter",()=>{

btn.style.transform="scale(1.05)";

});

btn.addEventListener("mouseleave",()=>{

btn.style.transform="scale(1)";

});

});


/*==========================================
        Console Message
==========================================*/

console.log("Women Safety System Loaded Successfully");

