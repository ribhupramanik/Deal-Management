$('.deals-slider').owlCarousel({
    loop:true,
    margin:-1,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:3,
            nav:false
        },
        1300:{
            items:5,
            nav:true,
            loop:false
        }
    }
})

// 

var $backToTop = $(".back-to-top");
$backToTop.hide();


$(window).on('scroll', function() {
  if ($(this).scrollTop() > 300) {
    $backToTop.fadeIn();
  } else {
    $backToTop.fadeOut();
  }
});

$backToTop.on('click', function(e) {
  $("html, body").animate({scrollTop: 0}, 500);
});


// 
$(function(){
  const togglePassword = document.querySelector("#togglePassword");
  const password = document.querySelector("#password");
  if(togglePassword){
  togglePassword.addEventListener("click", function () {
      const type = password.getAttribute("type") === "password" ? "text" : "password";
      password.setAttribute("type", type);
      this.classList.toggle("fa-eye");
  });
}
});


$(document).ready(function() {
  $(".profdropid").click(function(event) {
      event.stopPropagation(); // Prevent body click from immediately closing it
      $(".profdroplist").slideToggle();
  });

  $(document).click(function(event) {
      var $target = $(event.target);
      if (!$target.closest('.profile-drop-area').length) {
          $(".profdroplist").slideUp();
      }
  });

  $(".profdroplist").click(function(event) {
      event.stopPropagation(); // Prevent closing when clicking inside the dropdown
  });
});


$("#datepicker").datepicker();
$("#datepicker1").datepicker();

document.getElementById("accountNumber").addEventListener("input", function (e) {
  let value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
  value = value.match(/.{1,4}/g)?.join(" ") || ""; // Insert space every 4 digits
  this.value = value;
});

document.getElementById("accountNumber1").addEventListener("input", function (e) {
  let value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
  value = value.match(/.{1,4}/g)?.join(" ") || ""; // Insert space every 4 digits
  this.value = value;
});