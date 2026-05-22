function hideNavBar() {
  var x = document.querySelector(".navbar_style");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}