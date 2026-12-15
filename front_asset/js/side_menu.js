const nav = document.querySelector(".nav-container");

if (nav) {
  const toggle = nav.querySelector(".nav-toggle");
  
  if (toggle) {
    toggle.addEventListener("click", () => {
      if (nav.classList.contains("is-active")) {
        nav.classList.remove("is-active");
        toggle.classList.remove("bg-dark");
      }
      else {
        nav.classList.add("is-active");
        toggle.classList.add("bg-dark");
      }
    });
    
    
    
    // nav.addEventListener("blur", () => {
    //   nav.classList.remove("is-active");
    // });
  }
}



