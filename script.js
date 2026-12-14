const form = document.getElementById("payForm");
const route = document.getElementById("route");
const amount = document.getElementById("amount");
const mpesaBox = document.getElementById("mpesaBox");
const methods = document.querySelectorAll('input[name="payment_method"]');

// Block past dates
document.getElementById("date").min = new Date().toISOString().split("T")[0];

// Extra feature: auto-fill fare when a route is picked
route.addEventListener("change", function () {
  const opt = route.options[route.selectedIndex];
  amount.value = opt.dataset.fare || "";
});

// Show M-Pesa code box only for M-Pesa
methods.forEach(function (m) {
  m.addEventListener("change", function () {
    mpesaBox.style.display = m.value === "M-Pesa" ? "block" : "none";
  });
});

function setError(id, msg) {
  document.getElementById(id + "Err").textContent = msg;
  const field = document.getElementById(id);
  if (field) field.classList.toggle("invalid", msg !== "");
  return msg === "";
}

form.addEventListener("submit", function (e) {
  let ok = true;

  const name = document.getElementById("name").value.trim();
  ok = setError("name", /^[A-Za-z ]{3,}$/.test(name) ? "" : "Enter a valid name (letters only, min 3).") && ok;

  const phone = document.getElementById("phone").value.trim();
  ok = setError("phone", /^(07|01)\d{8}$/.test(phone) ? "" : "Phone must be 10 digits starting with 07 or 01.") && ok;

  const plate = document.getElementById("plate").value.trim();
  ok = setError("plate", /^K[A-Z]{2} ?\d{3}[A-Z]$/i.test(plate) ? "" : "Use a Kenyan plate like KCA 123A.") && ok;

  ok = setError("route", route.value ? "" : "Please select a route.") && ok;

  const method = document.querySelector('input[name="payment_method"]:checked');
  ok = setError("method", method ? "" : "Choose a payment method.") && ok;

  if (method && method.value === "M-Pesa") {
    const code = document.getElementById("mpesa").value.trim();
    ok = setError("mpesa", /^[A-Za-z0-9]{10}$/.test(code) ? "" : "M-Pesa code must be 10 letters/numbers.") && ok;
  }

  ok = setError("amount", amount.value > 0 ? "" : "Enter a valid fare amount.") && ok;
  ok = setError("date", document.getElementById("date").value ? "" : "Select the travel date.") && ok;
  ok = setError("confirm", document.getElementById("confirm").checked ? "" : "Please confirm the details.") && ok;

  if (!ok) e.preventDefault();
});