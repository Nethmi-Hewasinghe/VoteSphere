 //Re fresh site
document.getElementById("logo").addEventListener("click", function(e) {
  e.preventDefault();  // Prevent default anchor behavior
  location.reload();   // Reload the current page
});

var acc = document.getElementsByClassName("accordion");
for (var i = 0; i < acc.length; i++) {
    acc[i].onclick = function() {
        this.classList.toggle("active");
        
        var panel = this.nextElementSibling;
        
        if (panel.style.display === "block") {
            panel.style.display = "none";
        } else {
            panel.style.display = "block";
        }
    };
}

// log out 
document.getElementById('logoutBtn').addEventListener('click', function(event) {
  event.preventDefault(); // Prevents the default action of the link
  var confirmLogout = confirm("Are you sure you want to log out?");
  
  if (confirmLogout) {
      window.location.href = "Help.php"; //Change this to the actual logout script/page
  } 
});