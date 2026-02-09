const form = document.getElementById("loginForm");
const errorMsg = document.getElementById("errorMsg");

form.addEventListener("submit", async (e)=>{
  e.preventDefault();

  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  errorMsg.textContent = "Signing in...";

  const res = await fetch("/api/login.php",{
    method:"POST",
    headers:{ "Content-Type":"application/json" },
    body:JSON.stringify({email,password})
  });

  const data = await res.json();

  if(data.success){
    window.location.href = "/index.html";
  }else{
    errorMsg.textContent = data.message;
  }
});
