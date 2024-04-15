const form = document.getElementById("contact-form");
const fields = ["name", "email", "subject", "message"];
const data = {};
const error = document.querySelector(".error-message");
const loader = document.querySelector(".loading");
const submitButton = form.querySelector('button[type="submit"]');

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
    // Send request to the server
    loader.classList.add("d-block");
    submitButton.disabled = true;

    // Send API request
    const res = await axios.post("/components/process.php", data, {
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    console.log(res.data);

    loader.classList.remove("d-block");
    submitButton.disabled = false;
  } catch (err) {
    error.classList.add("d-block");
    loader.classList.remove("d-block");
    error.textContent = err.message;
    submitButton.disabled = false;
    setTimeout(function () {
      error.classList.remove("d-block");
      error.textContent = "";
    }, 3000);
  }
});
