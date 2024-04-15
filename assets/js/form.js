const form = document.getElementById("contact-form");
const fields = ["name", "email", "subject", "message"];
const data = {};
const error = document.querySelector(".error-message");

function isValidEmail(email) {
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailPattern.test(email);
}

form.addEventListener("submit", async function (e) {
  try {
    e.preventDefault();
    for (let field of fields) {
      const value = form.querySelector(`#${field}`).value;
      if (!value) throw new Error(`The ${field} is required`);
      if (field === "email" && !isValidEmail(value)) {
        throw new Error("Provide a valid email address");
      }
      data[field] = value;
    }
    console.log(data);
  } catch (err) {
    error.classList.add("d-block");
    error.textContent = err.message;
    setTimeout(function () {
      error.classList.remove("d-block");
      error.textContent = "";
    }, 5000);
  }
});
