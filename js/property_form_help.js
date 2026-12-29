(() => {
    const form = document.querySelector('.property-form-layout')?.closest('form');
    const list = form?.querySelector('.property-form-help-list');
    if (!form || !list) return;

    const labels = {
        locality: 'Localidad', address: 'Nombre de la vía', category: 'Operación (alquiler o venta)',
        sale_price: 'Precio de venta', rental_price: 'Precio de alquiler', guarantee: 'Fianza',
        typology: 'Tipología', state_conservation: 'Estado de conservación',
        meters_built: 'Metros cuadrados construidos', number_of_plants: 'Número de plantas',
        bedrooms: 'Número de dormitorios', bathrooms: 'Número de baños', rooms: 'Número de habitaciones',
        plant: 'Planta', elevator: 'Ascensor', energy_class: 'Clase energética',
        power_consumption_rating: 'Calificación de consumo de energía', max_num_tenants: 'Número máximo de inquilinos',
        garage_price: 'Precio del garaje', has_tenants: 'Estado de ocupación',
        plaza_capacity: 'Capacidad de la plaza', location_premises: 'Ubicación del local',
        linear_meters_of_facade: 'Metros lineales de fachada', stays: 'Estancias',
        number_of_shop_windows: 'Número de escaparates', title: 'Título del anuncio',
        description: 'Descripción', cover_image: 'Imagen de portada', 'more_images[]': 'Imágenes adicionales'
    };

    function visible(control) {
        for (let element = control.parentElement; element && element !== form; element = element.parentElement) {
            const style = window.getComputedStyle(element);
            if (style.display === 'none' || style.visibility === 'hidden' || element.hidden) return false;
        }
        return true;
    }

    function labelFor(control) {
        if (labels[control.name]) return labels[control.name];
        const container = control.closest('label, .div-col-1, .div-col-2, .div-col-3');
        const text = container?.querySelector('.title-label')?.textContent || control.placeholder;
        return text?.replace(/\s*\*\s*/g, '').trim();
    }

    function update() {
        const items = new Set();
        form.querySelectorAll('input[required], select[required], textarea[required], input[name="sale_price"], input[name="rental_price"]').forEach(control => {
            if (control.disabled || !visible(control)) return;
            const label = labelFor(control);
            if (label) items.add(label);
        });
        list.replaceChildren(...Array.from(items, text => {
            const item = document.createElement('li');
            item.textContent = text;
            return item;
        }));
    }

    form.addEventListener('change', () => setTimeout(update, 0));
    new MutationObserver(update).observe(form.querySelector('.container-main'), {
        subtree: true, attributes: true, attributeFilter: ['required', 'disabled', 'style', 'class', 'hidden']
    });
    update();
})();
