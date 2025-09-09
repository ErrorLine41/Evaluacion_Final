document.addEventListener("DOMContentLoaded", () => {
  const botonesAgregar = document.querySelectorAll(".btn-agregar");

  botonesAgregar.forEach(boton => {
    boton.addEventListener("click", () => {
      const idLibro = boton.getAttribute("data-id");
      alert(`Libro ${idLibro} agregado al carrito.`);

    });
  });
});
