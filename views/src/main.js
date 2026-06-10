function hideNavBar() {
  var x = document.querySelector(".navbar_style");
  var hamburguer_icon = document.querySelector("#show_menu_icon");

  if (x.style.display === "none") {
    hamburguer_icon.style.display = "none";
    x.style.display = "block";
  } else {
    hamburguer_icon.style.display = "block";
    x.style.display = "none";
  }
}