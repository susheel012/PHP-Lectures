document.querySelector(".form").addEventListener("submit", function(e) {
    let email = document.querySelector(".form-control-plaintext").value;
    let pass = document.querySelector("#inputPassword2").value;

    if (email === "" || pass === "") {
      alert("Input fields must not be empty");
      e.preventDefault(); // Prevent form submission
    }
  });