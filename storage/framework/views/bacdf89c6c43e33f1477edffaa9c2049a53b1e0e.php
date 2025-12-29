<div class="product-container px-36">
    <div class="product-details">
        <div class="product-image">
            <img src="https://img.freepik.com/foto-gratis/primer-plano-diseno-moderno-calzado-deportivo-multicolor-generado-ia_188544-19598.jpg"
                alt="Producto Ejemplo" />
        </div>
        <div class="product-info">
            <h1 class="product-name">Calzado Deportivo Multicolor</h1>
            <div class="product-price" id="product-price">$29.99</div>
            <hr />
            <div class="product-specs">
                <div class="spec-item">
                    <span class="spec-label">Tamaño:</span>
                    <span class="spec-value">M</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Color:</span>
                    <span class="spec-value color-box" style="background-color: #00d1d8;"></span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Categoría:</span>
                    <span class="spec-value">Zapatilla</span>
                </div>
            </div>
            <form action="#" method="POST" class="order-form">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="tel" id="phone" name="phone" required />
                </div>
                <div class="form-group">
                    <label for="address">Dirección</label>
                    <input type="text" id="address" name="address" required />
                </div>
                <div class="form-group">
                    <label for="quantity">Cantidad</label>
                    <input type="number" id="quantity" name="quantity" min="1" required />
                </div>
                <input type="hidden" id="product_id" value="1234567890" />
                <input type="hidden" id="product_price" value="29.99" />

                <button class="btn-submit" id="checkout-btn" type="button">
                    <span class="icon-credit-card text-center">💳</span>Pagar
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://sdk.mercadopago.com/js/v2"></script>
<script>
    const mp = new MercadoPago("<?php echo e(env('MERCADO_PAGO_PUBLIC_KEY')); ?>");

    document.getElementById('checkout-btn').addEventListener('click', function() {
        const cantidad = parseInt(document.getElementById('quantity').value, 10);
        const nombre = document.getElementById('phone').value;
        const telefono = document.getElementById('phone').value;
        const direccion = document.getElementById('address').value;

        if (!cantidad || !telefono || !direccion) {
            Swal.fire({
                title: 'Error!',
                text: 'Por favor, completa todos los campos del formulario.',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }

        const orderData = {
            product: [{
                id: document.getElementById('product_id').value,
                title: document.querySelector('.product-name').innerText,
                description: 'Descripción del producto', // Puedes ajustar esto si tienes más información
                currency_id: "USD",
                quantity: cantidad,
                unit_price: parseFloat(document.getElementById('product_price').value),
            }],
            name: nombre,
            surname: '', // Si tienes un campo de apellido, añádelo aquí
            email: '', // Agrega el correo electrónico si es necesario
            phone: telefono,
            address: direccion,
        };

        console.log('Datos del pedido:', orderData);

        fetch('/create-preference', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify(orderData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }
                return response.json();
            })
            .then(preference => {
                if (preference.error) {
                    throw new Error(preference.error);
                }
                mp.checkout({
                    preference: {
                        id: preference.id // Asegúrate de que esta línea sea correcta
                    },
                    autoOpen: true
                });
                console.log('Respuesta de la preferencia:', preference);
            })
            .catch(error => console.error('Error al crear la preferencia:', error));
    });
</script>
<?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/livewire/venta.blade.php ENDPATH**/ ?>