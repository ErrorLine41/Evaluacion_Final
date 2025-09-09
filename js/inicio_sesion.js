document.addEventListener("DOMContentLoaded", () => {
  const passwordInput = document.getElementById("passwordLogin");
  const mensajePass = document.getElementById("mensajePass");

  passwordInput.addEventListener("input", () => {
    const valor = passwordInput.value;
    if (valor.length < 6) {
      mensajePass.textContent = "La contraseña debe tener al menos 6 caracteres.";
    } else if (!/[A-Z]/.test(valor) || !/[0-9]/.test(valor)) {
      mensajePass.textContent = "Debe contener al menos una mayúscula y un número.";
    } else {
      mensajePass.textContent = "";
    }
  });
});
