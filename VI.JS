
const slide=document.querySelectorAll(".slider img");
let slideIndex=0;
let intervalId=null;

document.addEventListener("DOMContentLoaded",initializeSlider);
function initializeSlider(){

    if (slide.length>0){
    slide[slideIndex].classlist.add("displaySlide");
    intervalId=setInterval(nextImage,2000);
    }
}
function showSlide(index){

    if(index>=slide.length){
        slideIndex=0;
    }
    else {
        slideIndex=slide.length-1;
    }

    slide.forEach(slide=>{
        slide.classlist.remove("displaySlide");
    });
    slide[slideIndex].classlist.add("displaySlide");
}
function prevImage(){
    clearInterval(intervalId);
    slideIndex= slideIndex-1;

    showSlide(slideIndex);
}
function nextImage(){
    slideIndex++;
    showSlide(slideIndex);
}