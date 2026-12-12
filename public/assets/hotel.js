// Controles de presentación. Laravel vuelve a comprobar importes, permisos y fechas en el servidor.
const menu = document.querySelector('[data-menu]');
menu?.addEventListener('click', () => {
    const abierto = document.querySelector('.rail').classList.toggle('open');
    menu.setAttribute('aria-expanded', String(abierto));
});
document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

const reserva = document.querySelector('[data-cotizacion]');
if (reserva) {
    const soles = (centimos) => new Intl.NumberFormat('es-PE', {
        style: 'currency', currency: 'PEN'
    }).format(centimos / 100);
    function actualizar() {
        const cuarto = reserva.elements.habitacion_id.selectedOptions[0];
        const inicio = reserva.elements.entrada.valueAsNumber;
        const fin = reserva.elements.salida.valueAsNumber;
        const noches = Math.max(0, Math.round((fin - inicio) / 86400000)) || 0;
        const tarifa = Math.round(Number(reserva.dataset.tarifa || cuarto?.dataset.tarifa || 0) * 100);
        const adelanto = Math.round(Number(reserva.elements.adelanto?.value || reserva.dataset.abonado || 0) * 100);
        const valores = {noches: noches, tarifa: soles(tarifa), total: soles(noches * tarifa),
            saldo: soles(noches * tarifa - adelanto)};
        Object.entries(valores).forEach(([campo, valor]) => {
            document.getElementById('calculo-' + campo).textContent = valor;
        });
    }
    reserva.addEventListener('input', actualizar);
    reserva.addEventListener('change', actualizar);
    actualizar();
}
document.querySelectorAll('[data-metodo]').forEach((selector) => {
    const grupo = selector.closest('form');
    const referencia = grupo.querySelector('[name="referencia"]');
    const adelanto = grupo.querySelector('[name="adelanto"]');
    function ajustar() {
        const usaYape = selector.value === 'YAPE' && (!adelanto || Number(adelanto.value) > 0);
        referencia.required = usaYape;
        referencia.closest('.field').hidden = !usaYape;
    }
    selector.addEventListener('change', ajustar);
    adelanto?.addEventListener('input', ajustar);
    ajustar();
});

// Recalcula los cuartos libres al cambiar fechas o cantidad de huéspedes.
const catalogoCuartos = document.getElementById('habitaciones-opciones');
if (reserva && catalogoCuartos) {
    const cuartos = JSON.parse(catalogoCuartos.textContent);
    const selector = reserva.elements.habitacion_id;
    const inicial = document.getElementById('habitacion-inicial').value;
    function filtrarCuartos(preferida = selector.value) {
        const entrada = reserva.elements.entrada.value;
        const salida = reserva.elements.salida.value;
        const personas = Number(reserva.elements.cantidad_personas.value);
        const validas = entrada && salida && entrada < salida && personas >= 1;
        const libres = validas ? cuartos.filter(h => h.capacidad >= personas &&
            !h.reservas.some(r => r.entrada < salida && r.salida > entrada)) : [];
        selector.replaceChildren(new Option('Seleccionar habitación', ''));
        libres.forEach(h => {
            const opcion = new Option(`${h.numero} · ${h.categoria} · ${h.capacidad} pers.`, h.id);
            opcion.dataset.tarifa = h.tarifa;
            selector.add(opcion);
        });
        selector.value = libres.some(h => String(h.id) === String(preferida)) ? preferida : '';
        selector.disabled = !libres.length;
        reserva.querySelector('button[type="submit"], button.btn').disabled = !libres.length;
        reserva.querySelector('[data-disponibilidad-aviso]').textContent = !validas
            ? 'Indica fechas válidas y cantidad de personas.' : libres.length
            ? `${libres.length} habitación(es) disponibles para tu selección.`
            : 'No hay habitaciones disponibles. Cambia las fechas o la cantidad de personas.';
        selector.dispatchEvent(new Event('change', {bubbles: true}));
    }
    ['entrada', 'salida', 'cantidad_personas'].forEach(campo => {
        reserva.elements[campo].addEventListener('input', () => filtrarCuartos());
    });
    filtrarCuartos(inicial);
}
