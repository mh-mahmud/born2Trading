$(document).ready(function(){

$(function(){
   $('.navbar-nav li a[href^="'+document.location+'"]').parent().addClass("current_page");
});

});

