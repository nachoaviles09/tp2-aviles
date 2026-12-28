const API_BASE = "../backend/api";

const tablaClases = document.getElementById("tabla-clases");
const tablaEntrenadores = document.getElementById("tabla-entrenadores");
const buscadorClase = document.getElementById("buscador-clase");
const filtroDia = document.getElementById("filtro-dia");
const filtroCupo = document.getElementById("filtro-cupo");
const filtroEspecialidad = document.getElementById("filtro-especialidad");
const resumenTotal = document.getElementById("resumen-total");
const resumenInscriptos = document.getElementById("resumen-inscriptos");
const resumenCupos = document.getElementById("resumen-cupos");
const seccionFormulario = document.getElementById("seccion-formulario");
const tituloForm = document.getElementById("titulo-form");
const formClase = document.getElementById("form-clase");
const inputClaseId = document.getElementById("clase-id");
const selectEntrenadorForm = document.getElementById("entrenador-clase");
const btnGuardar = document.getElementById("btn-guardar");
const btnCancelar = document.getElementById("btn-cancelar");
const mensajeTabla = document.getElementById("mensaje-tabla");
const mensajeForm = document.getElementById("mensaje-form");

let clasesActuales = [];
let entrenadoresCatalogo = [];

function escaparHtml(texto) {
  const div = document.createElement("div");
  div.textContent = String(texto ?? "");
  return div.innerHTML;
}

function mostrarAlerta(contenedor, texto, tipo) {
  contenedor.textContent = texto;
  contenedor.className = `alerta ${
    tipo === "error" ? "alerta-error" : "alerta-ok"
  }`;
}

function ocultarAlerta(contenedor) {
  contenedor.textContent = "";
  contenedor.className = "alerta oculto";
}

async function cargarResumen() {
  try {
    const respuesta = await fetch(`${API_BASE}/resumen.php`);
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      return;
    }

    resumenTotal.textContent = Number(datos.total ?? 0);
    resumenInscriptos.textContent = Number(datos.inscriptosTotales ?? 0);
    resumenCupos.textContent = Number(datos.cuposTotales ?? 0);
  } catch (error) {
    console.error("Error al cargar el resumen:", error);
  }
}

async function cargarClases() {
  const params = new URLSearchParams();
  const textoBusqueda = buscadorClase.value.trim();

  if (textoBusqueda !== "") {
    params.set("buscar", textoBusqueda);
  }
  if (filtroDia.value !== "") {
    params.set("dia", filtroDia.value);
  }
  if (filtroCupo.checked) {
    params.set("con_cupo", "1");
  }

  const queryString = params.toString();
  const url = `${API_BASE}/clases_grupales_listar.php${queryString ? `?${queryString}` : ""}`;

  try {
    const respuesta = await fetch(url);
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      mostrarAlerta(
        mensajeTabla,
        (datos.errores && datos.errores.join(" ")) || "No se pudieron cargar las clases.",
        "error"
      );
      return;
    }

    clasesActuales = datos;
    renderizarClases(clasesActuales);
  } catch (error) {
    mostrarAlerta(
      mensajeTabla,
      "Error de conexión con el servidor al cargar las clases.",
      "error"
    );
  }
}

function renderizarClases(lista) {
  if (lista.length === 0) {
    tablaClases.innerHTML = `
      <tr>
        <td colspan="7" class="vacio">No se encontraron clases grupales con los filtros seleccionados.</td>
      </tr>
    `;
    return;
  }

  tablaClases.innerHTML = lista.map((clase) => {
    const id = Number(clase.clase_grupal_id);
    const inscriptos = Number(clase.inscriptos);
    const cupoMaximo = Number(clase.cupoMaximo);
    const disponible = inscriptos < cupoMaximo;
    const badge = disponible
      ? '<span class="badge badge-ok">Con cupo</span>'
      : '<span class="badge badge-lleno">Completo</span>';

    return `
      <tr>
        <td>${id}</td>
        <td>${escaparHtml(clase.nombre)}</td>
        <td>${escaparHtml(clase.dia)}</td>
        <td>${escaparHtml(clase.entrenador_nombre)}</td>
        <td>${inscriptos} / ${cupoMaximo}</td>
        <td>${badge}</td>
        <td>
          <div class="acciones-fila">
            <button type="button" class="btn-accion btn-inscribir" data-accion="inscribir" data-id="${id}">Inscribir</button>
            <button type="button" class="btn-accion btn-editar" data-accion="editar" data-id="${id}">Editar</button>
            <button type="button" class="btn-accion btn-eliminar" data-accion="eliminar" data-id="${id}">Eliminar</button>
          </div>
        </td>
      </tr>
    `;
  }).join("");
}

async function inicializarEntrenadores() {
  try {
    const respuesta = await fetch(`${API_BASE}/entrenadores_listar.php`);
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      return;
    }

    entrenadoresCatalogo = datos;
    selectEntrenadorForm.innerHTML = entrenadoresCatalogo.map((entrenador) => `
      <option value="${Number(entrenador.entrenador_id)}">
        ${escaparHtml(entrenador.nombre)} ${escaparHtml(entrenador.apellido)} (${escaparHtml(entrenador.especialidad)})
      </option>
    `).join("");

    const especialidadesUnicas = [
      ...new Set(entrenadoresCatalogo.map((entrenador) => entrenador.especialidad))
    ];

    especialidadesUnicas.forEach((especialidad) => {
      const option = document.createElement("option");
      option.value = especialidad;
      option.textContent = especialidad;
      filtroEspecialidad.appendChild(option);
    });

    renderizarEntrenadores(entrenadoresCatalogo);
  } catch (error) {
    console.error("Error al cargar entrenadores:", error);
  }
}

async function cargarEntrenadoresFiltrados() {
  const params = new URLSearchParams();

  if (filtroEspecialidad.value !== "") {
    params.set("especialidad", filtroEspecialidad.value);
  }

  const queryString = params.toString();
  const url = `${API_BASE}/entrenadores_listar.php${queryString ? `?${queryString}` : ""}`;

  try {
    const respuesta = await fetch(url);
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      return;
    }

    renderizarEntrenadores(datos);
  } catch (error) {
    console.error("Error al filtrar entrenadores:", error);
  }
}

function renderizarEntrenadores(lista) {
  if (lista.length === 0) {
    tablaEntrenadores.innerHTML = `
      <tr>
        <td colspan="5" class="vacio">No hay entrenadores para esa especialidad.</td>
      </tr>
    `;
    return;
  }

  tablaEntrenadores.innerHTML = lista.map((entrenador) => `
    <tr>
      <td>${Number(entrenador.entrenador_id)}</td>
      <td>${escaparHtml(entrenador.nombre)} ${escaparHtml(entrenador.apellido)}</td>
      <td>${escaparHtml(entrenador.especialidad)}</td>
      <td>${escaparHtml(entrenador.matricula)}</td>
      <td>${escaparHtml(entrenador.email)}</td>
    </tr>
  `).join("");
}

function validarClaseGrupal(nombre, dia, cupoMaximo, inscriptos, entrenadorId) {
  const diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes", "sabado"];

  if (nombre === "") {
    return "El nombre de la clase no puede estar vacío.";
  }
  if (!diasValidos.includes(dia)) {
    return "El día debe ser de lunes a sabado (sin tilde).";
  }
  if (!Number.isInteger(cupoMaximo) || cupoMaximo < 1 || cupoMaximo > 50) {
    return "El cupo máximo debe ser un entero entre 1 y 50.";
  }
  if (!Number.isInteger(inscriptos) || inscriptos < 0 || inscriptos > cupoMaximo) {
    return `Los inscriptos deben ser un entero entre 0 y ${cupoMaximo}.`;
  }

  const existeEntrenador = entrenadoresCatalogo.some(
    (entrenador) => Number(entrenador.entrenador_id) === entrenadorId
  );
  if (!existeEntrenador) {
    return "Debe seleccionar un entrenador válido.";
  }

  return null;
}

function activarModoEdicion(clase) {
  inputClaseId.value = Number(clase.clase_grupal_id);
  document.getElementById("nombre-clase").value = clase.nombre;
  document.getElementById("dia-clase").value = clase.dia;
  document.getElementById("cupo-maximo").value = Number(clase.cupoMaximo);
  document.getElementById("inscriptos-clase").value = Number(clase.inscriptos);
  selectEntrenadorForm.value = Number(clase.entrenador_id);

  tituloForm.textContent = `Editar Clase Grupal #${Number(clase.clase_grupal_id)}`;
  btnGuardar.textContent = "Guardar Cambios";
  btnCancelar.classList.remove("oculto");
  ocultarAlerta(mensajeForm);
  seccionFormulario.scrollIntoView({ behavior: "smooth" });
}

function resetearFormulario() {
  formClase.reset();
  inputClaseId.value = "";
  tituloForm.textContent = "Alta de Clase Grupal";
  btnGuardar.textContent = "Agregar Clase Grupal";
  btnCancelar.classList.add("oculto");
}

async function inscribirEnClase(claseId) {
  ocultarAlerta(mensajeTabla);

  const formData = new FormData();
  formData.append("clase_grupal_id", String(claseId));

  try {
    const respuesta = await fetch(`${API_BASE}/inscribir.php`, {
      method: "POST",
      body: formData
    });
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      const errorMsg = (datos.errores && datos.errores.join(" ")) || "No se pudo realizar la inscripción.";
      mostrarAlerta(mensajeTabla, errorMsg, "error");
      return;
    }

    mostrarAlerta(
      mensajeTabla,
      `Inscripción realizada con éxito. Inscriptos: ${datos.inscriptos} (Cupos disponibles: ${datos.cuposDisponibles}).`,
      "ok"
    );
    await Promise.all([cargarClases(), cargarResumen()]);
  } catch (error) {
    mostrarAlerta(mensajeTabla, "Error de conexión al intentar inscribir en la clase.", "error");
  }
}

async function eliminarClase(claseId) {
  const clase = clasesActuales.find((c) => Number(c.clase_grupal_id) === claseId);
  const nombreClase = clase ? clase.nombre : `#${claseId}`;

  if (!confirm(`¿Seguro que deseás eliminar la clase "${nombreClase}"?`)) {
    return;
  }

  ocultarAlerta(mensajeTabla);
  const formData = new FormData();
  formData.append("clase_grupal_id", String(claseId));

  try {
    const respuesta = await fetch(`${API_BASE}/clase_grupal_eliminar.php`, {
      method: "POST",
      body: formData
    });
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      const errorMsg = (datos.errores && datos.errores.join(" ")) || "No se pudo eliminar la clase.";
      mostrarAlerta(mensajeTabla, errorMsg, "error");
      return;
    }

    if (Number(inputClaseId.value) === claseId) {
      resetearFormulario();
    }

    mostrarAlerta(mensajeTabla, `Clase "${nombreClase}" eliminada correctamente.`, "ok");
    await Promise.all([cargarClases(), cargarResumen()]);
  } catch (error) {
    mostrarAlerta(mensajeTabla, "Error de conexión al intentar eliminar la clase.", "error");
  }
}

tablaClases.addEventListener("click", (evento) => {
  const boton = evento.target.closest("button[data-accion]");
  if (!boton) {
    return;
  }

  const accion = boton.dataset.accion;
  const id = Number(boton.dataset.id);

  if (accion === "inscribir") {
    inscribirEnClase(id);
  } else if (accion === "editar") {
    const clase = clasesActuales.find((c) => Number(c.clase_grupal_id) === id);
    if (clase) {
      activarModoEdicion(clase);
    }
  } else if (accion === "eliminar") {
    eliminarClase(id);
  }
});

formClase.addEventListener("submit", async (evento) => {
  evento.preventDefault();

  const idEdicion = inputClaseId.value.trim();
  const esEdicion = idEdicion !== "";
  const nombre = document.getElementById("nombre-clase").value.trim();
  const dia = document.getElementById("dia-clase").value.trim().toLowerCase();
  const cupoMaximo = Number(document.getElementById("cupo-maximo").value);
  const inscriptos = Number(document.getElementById("inscriptos-clase").value);
  const entrenadorId = Number(selectEntrenadorForm.value);

  const errorValidacion = validarClaseGrupal(nombre, dia, cupoMaximo, inscriptos, entrenadorId);
  if (errorValidacion !== null) {
    mostrarAlerta(mensajeForm, errorValidacion, "error");
    return;
  }

  const formData = new FormData();
  if (esEdicion) {
    formData.append("clase_grupal_id", idEdicion);
  }
  formData.append("nombre", nombre);
  formData.append("dia", dia);
  formData.append("cupoMaximo", String(cupoMaximo));
  formData.append("inscriptos", String(inscriptos));
  formData.append("entrenador_id", String(entrenadorId));

  const endpoint = esEdicion
    ? `${API_BASE}/clase_grupal_modificar.php`
    : `${API_BASE}/clase_grupal_crear.php`;

  try {
    const respuesta = await fetch(endpoint, {
      method: "POST",
      body: formData
    });
    const datos = await respuesta.json();

    if (!respuesta.ok) {
      const errorServidor = (datos.errores && datos.errores.join(" ")) || "Error al guardar la clase grupal.";
      mostrarAlerta(mensajeForm, errorServidor, "error");
      return;
    }

    resetearFormulario();
    mostrarAlerta(
      mensajeForm,
      esEdicion
        ? `Clase "${nombre}" modificada correctamente.`
        : `Clase "${nombre}" creada correctamente (ID #${datos.clase_grupal_id}).`,
      "ok"
    );
    await Promise.all([cargarClases(), cargarResumen()]);
  } catch (error) {
    mostrarAlerta(mensajeForm, "Error de conexión con el servidor al guardar la clase.", "error");
  }
});

btnCancelar.addEventListener("click", () => {
  resetearFormulario();
  ocultarAlerta(mensajeForm);
});

buscadorClase.addEventListener("input", cargarClases);
filtroDia.addEventListener("change", cargarClases);
filtroCupo.addEventListener("change", cargarClases);
filtroEspecialidad.addEventListener("change", cargarEntrenadoresFiltrados);

inicializarEntrenadores();
cargarClases();
cargarResumen();
