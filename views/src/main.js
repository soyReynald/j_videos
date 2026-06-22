function hideNavBar() {
  var nav_bar = document.querySelector(".navbar_style");
  var menu_icon = document.querySelector("#show_menu_icon");


  if (nav_bar.style.display === "none") {
    menu_icon.style.display = "none";
    nav_bar.style.display = "block";
  } else {
    menu_icon.classList.add("floating_menu_overAnimation");
    menu_icon.style.display = "block";
    nav_bar.style.display = "none";
  }
}