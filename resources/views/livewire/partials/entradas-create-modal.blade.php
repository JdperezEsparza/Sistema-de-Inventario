<div class="modal-header">
    <h5 class="modal-title">
        <i class="fas fa-plus mr-2"></i>
        Nueva Entrada
    </h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<form id="createEntradaForm" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="row">
            <!-- Proveedor -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="id_proveedores">Proveedor <span class="text-danger">*</span></label>
                    <select class="form-control" id="id_proveedores" name="id_proveedores" required>
                        <option value="">Seleccione un proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="error-id_proveedores"></div>
                </div>
            </div>

            <!-- Producto -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="id_productos">Producto <span class="text-danger">*</span></label>
                    <select class="form-control" id="id_productos" name="id_productos" required>
                        <option value="">Seleccione un producto</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="error-id_productos"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Cantidad -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cantidad">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control" 
                           id="cantidad" 
                           name="cantidad" 
                           min="1" 
                           required 
                           placeholder="Ingrese la cantidad">
                    <div class="invalid-feedback" id="error-cantidad"></div>
                </div>
            </div>

            <!-- Estado -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="estado">Estado</label>
                    <select class="form-control" id="estado" name="estado">
                        <option value="0">Inactivo</option>
                        <option value="1">Activo</option>
                    </select>
                    <small class="form-text text-muted">
                        Si está activo, se sumará al stock del producto
                    </small>
                </div>
            </div>
        </div>

        <!-- Observación -->
        <div class="form-group">
            <label for="observacion">Observación</label>
            <textarea class="form-control" 
                      id="observacion" 
                      name="observacion" 
                      rows="3" 
                      maxlength="1000"
                      placeholder="Observaciones adicionales sobre esta entrada (opcional)"></textarea>
            <small class="form-text text-muted">Máximo 1000 caracteres</small>
            <div class="invalid-feedback" id="error-observacion"></div>
        </div>

        <!-- Soporte -->
        <div class="form-group">
            <label for="soporte">Archivo de Soporte</label>
            <div class="custom-file">
                <input type="file" 
                       class="custom-file-input" 
                       id="soporte" 
                       name="soporte"
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <label class="custom-file-label" for="soporte">Seleccionar archivo...</label>
            </div>
            <small class="form-text text-muted">
                Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamaño máximo: 5MB
            </small>
            <div class="invalid-feedback" id="error-soporte"></div>
        </div>

        <!-- Información adicional -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Información:</strong>
            <ul class="mb-0">
                <li>Los campos marcados con <span class="text-danger">*</span> son obligatorios</li>
                <li>Si la entrada está activa, la cantidad se sumará automáticamente al stock del producto</li>
                <li>El archivo de soporte es opcional y puede subirse posteriormente</li>
            </ul>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times mr-1"></i>
            Cancelar
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-1"></i>
            Guardar Entrada
        </button>
    </div>
</form>

<script>
$(document).ready(function() {
    // Actualizar label del archivo
    $('#soporte').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Seleccionar archivo...');
    });

    // Envío del formulario
    $('#createEntradaForm').on('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.html();
        
        // Deshabilitar botón y mostrar loading
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Guardando...');
        
        // Limpiar errores anteriores
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        $.ajax({
            url: '{{ route("entradas.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#createEntradaModal').modal('hide');
                    location.reload(); // Recargar la página para mostrar la nueva entrada
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#' + key).addClass('is-invalid');
                        $('#error-' + key).text(value[0]);
                    });
                    toastr.error('Por favor corrija los errores en el formulario');
                } else {
                    toastr.error('Error al crear la entrada. Intente nuevamente.');
                }
            },
            complete: function() {
                // Restaurar botón
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // Validación en tiempo real para cantidad
    $('#cantidad').on('input', function() {
        let valor = parseInt($(this).val());
        if (valor < 1) {
            $(this).addClass('is-invalid');
            $('#error-cantidad').text('La cantidad debe ser mayor a 0');
        } else {
            $(this).removeClass('is-invalid');
            $('#error-cantidad').text('');
        }
    });

    // Contador de caracteres para observación
    $('#observacion').on('input', function() {
        let actual = $(this).val().length;
        let maximo = 1000;
        let restantes = maximo - actual;
        
        $(this).next('.form-text').html(`Máximo 1000 caracteres (${restantes} restantes)`);
        
        if (actual > maximo) {
            $(this).addClass('is-invalid');
            $('#error-observacion').text('Ha excedido el límite de caracteres permitido');
        } else {
            $(this).removeClass('is-invalid');
            $('#error-observacion').text('');
        }
    });
});
</script>