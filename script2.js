
document.querySelector(".form").addEventListener("submit", function (e) {
  let name = document.querySelector("#name").value;
  let dest = document.querySelector("#dest").value;
  let date = document.querySelector("#date").value;

  if (name === "" || dest === "" || date == "") {
    alert("Input fields must not be empty");
    e.preventDefault(); // Prevent form submission
  }  

});  
