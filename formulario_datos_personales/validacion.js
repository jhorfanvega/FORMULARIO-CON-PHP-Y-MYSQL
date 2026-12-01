const formulario = document.querySelector('#formulario');
const boton = document.querySelector('#botonGuardar');

const reglas = {
  primer_nombre: { mensaje: 'Escriba el primer nombre.', validar: v => v.trim().length >= 2 },
  primer_apellido: { mensaje: 'Escriba el primer apellido.', validar: v => v.trim().length >= 2 },
  email: { mensaje: 'Ingrese un correo electrónico válido.', validar: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) },
  telefono: { mensaje: 'Ingrese entre 7 y 20 caracteres telefónicos válidos.', validar: v => /^[0-9+()\-\s]{7,20}$/.test(v) },
  direccion: { mensaje: 'Escriba una dirección válida.', validar: v => v.trim().length >= 5 },
  ciudad: { mensaje: 'Escriba la ciudad.', validar: v => v.trim().length >= 2 }
};

function revisar(input) {
  const regla = reglas[input.name];
  if (!regla) return true;
  const valido = regla.validar(input.value);
  input.classList.toggle('invalido', !valido);
  input.nextElementSibling.textContent = valido ? '' : regla.mensaje;
  return valido;
}

Object.keys(reglas).forEach(nombre => {
  const input = formulario.elements[nombre];
  input.addEventListener('blur', () => revisar(input));
  input.addEventListener('input', () => { if (input.classList.contains('invalido')) revisar(input); });
});

formulario.addEventListener('submit', event => {
  const camposValidos = Object.keys(reglas).map(nombre => revisar(formulario.elements[nombre])).every(Boolean);
  const acepta = document.querySelector('#acepta');
  document.querySelector('#error-acepta').textContent = acepta.checked ? '' : 'Debe aceptar el tratamiento de datos.';
  if (!camposValidos || !acepta.checked) {
    event.preventDefault();
    formulario.querySelector('.invalido')?.focus();
    return;
  }
  boton.disabled = true;
  boton.querySelector('span').textContent = 'Guardando...';
});
