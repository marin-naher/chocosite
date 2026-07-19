function toggleMenu() {
    document.getElementById("myDropdown").classList.toggle("show");
    document.getElementById("arrow").classList.toggle("rotate-right");
}

function toggleSubMenu(event) {
    event.stopPropagation();
    //event.preventDefault();
    document.getElementById("subDropdown").classList.toggle("show");
    document.getElementById("sub-arrow").classList.toggle("rotate-right");
}

function toggleProfileMenu(event) {
    event.stopPropagation();
    document.getElementById("profileMenu").classList.toggle("show");
    document.getElementById("profile-arrow").classList.toggle("rotate-right");
}

window.onclick = function(event) {

    if (!event.target.closest(".dropdown")) {
        document.getElementById("myDropdown").classList.remove("show");
        document.getElementById("arrow").classList.remove("rotate-right");
        document.getElementById("subDropdown").classList.remove("show");
        document.getElementById("sub-arrow").classList.remove("rotate-right");
    }

    if (!event.target.closest(".profile-dropdown")) {
        document.getElementById("profileMenu").classList.remove("show");
        document.getElementById("profile-arrow").classList.remove("rotate-right");
    }
};


//form validation
function togglePassword(inputId, iconId){
    let input = document.getElementById(inputId);
    let icon = document.getElementById(iconId);

    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }else{
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
//Form Validation
document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
      const nameInput = form.querySelector('#fullname');
      const emailInput = form.querySelector('#email');
      const passInputs = form.querySelectorAll('input[type="password"]');
      const checkboxInput = form.querySelector(".terms-check");
      const nameRegex = /^[A-Za-z.\-\s]+$/;
      const emailRegex = /^\S+@\S+\.\S+$/;

      if(nameInput && nameInput.value.trim()!==""){
        if(!nameRegex.test(nameInput.value.trim())){
          e.preventDefault();
          alert('Only alphabet is allow');
          nameInput.focus();
          return;
        }
      }

      if(emailInput && emailInput.value.trim()!==""){
        if(!emailRegex.test(emailInput.value.trim())){
          e.preventDefault();
          alert('Please enter a valid email');
          emailInput.focus();
          return;
        }
      }

      if(passInputs.length>0){
        const password = passInputs[0].value.trim();
        if(password!=="" && password.length<6){
          e.preventDefault();
          alert('password will be minimum 6 characters');
          passInputs[0].focus();
          return;
        }
        if(passInputs.length>1){
          const confirmPassword = passInputs[1].value;
          if(password!== confirmPassword){ 
            e.preventDefault();
            alert('password not match');
            passInputs[1].focus();
            return;
          }
        }
      }

      if(checkboxInput){
        if(!checkboxInput.checked){
          e.preventDefault();
          alert('Please accept Terms & Conditions');
          checkboxInput.focus(); 
          return;
        }
      }
    });
  });
});