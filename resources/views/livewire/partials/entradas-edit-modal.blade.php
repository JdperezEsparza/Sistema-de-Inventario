<!-- entradas-edit-modal.blade.php -->
<div class="modal-header">
    <h5 class="modal-title">
        <i class="fas fa-edit mr-2"></i>
        Editar Entrada #{{ $entrada->id }}
    </h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<form id="editEntradaForm" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <!-- Proveedor -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="edit_id_proveedores">Proveedor <span class="text-danger">*</span></label>
                    <select class="form-control" id="edit_id_proveedores" name="id_proveedores" required>
                        <option value="">Seleccione un proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" 
                                    {{ $entrada->id_proveedores == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="edit-error-id_proveedores"></div>
                </div>
            </div>

            <!-- Producto -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="edit_id_productos">Producto <span class="text-danger">*</span></label>
                    <select class="form-control" id="edit_id_productos" name="id_productos" required>
                        <option value="">Seleccione un producto</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}" 
                                    {{ $entrada->id_productos == $producto->id ? 'selected' : '' }}>
                                {{ $producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="edit-error-id_productos"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Cantidad -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="edit_cantidad">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control" 
                           id="edit_cantidad" 
                           name="cantidad" 
                           min="1" 
                           required 
                           value="{{ $entrada->cantidad }}"
                           placeholder="Ingrese la cantidad">
                    <div class="invalid-feedback" id="edit-error-cantidad"></div>
                    <small class="form-text text-muted">
                        Cantidad anterior: <strong>{{ number_format($entrada->cantidad) }}</strong>
                    </small>
                </div>
            </div>

            <!-- Estado -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="edit_estado">Estado</label>
                    <select class="form-control" id="edit_estado" name="estado">
                        <option value="0" {{ !$entrada->estado ? 'selected' : '' }}>Inactivo</option>
                        <option value="1" {{ $entrada->estado ? 'selected' : '' }}>Activo</option>
                    </select>
                    <small class="form-text text-muted">
                        Estado actual: 
                        <span class="badge {{ $entrada->estado ? 'badge-success' : 'badge-secondary' }}">
                            {{ $entrada->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </small>
                </div>
            </div>
        </div>

        <!-- Observación -->
        <div class="form-group">
            <label for="edit_observacion">Observación</label>
            <textarea class="form-control" 
                      id="edit_observacion" 
                      name="observacion" 
                      rows="3" 
                      maxlength="1000"
                      placeholder="Observaciones adicionales sobre esta entrada (opcional)">{{ $entrada->observacion }}</textarea>
            <small class="form-text text-muted">Máximo 1000 caracteres</small>
            <div class="invalid-feedback" id="edit-error-observacion"></div>
        </div>

        <!-- Soporte actual -->
        @if($entrada->soporte)
        <div class="form-group">
            <label>Archivo de Soporte Actual</label>
            <div class="d-flex align-items-center">
                <a href="{{ Storage::url($entrada->soporte) }}" 
                   target="_blank" 
                   class="btn btn-sm btn-outline-primary mr-2">
                    <i class="fas fa-file mr-1"></i>
                    Ver Archivo Actual
                </a>
                <button type="button" 
                        class="btn btn-sm btn-outline-danger" 
                        onclick="eliminarSoporte()">
                    <i class="fas fa-trash mr-1"></i>
                    Eliminar
                </button>
            </div>
        </div>
        @endif

        <!-- Nuevo soporte -->
        <div class="form-group">
            <label for="edit_soporte">
                {{ $entrada->soporte ? 'Reemplazar Archivo de Soporte' : 'Archivo de Soporte' }}
            </label>
            <div class="custom-file">
                <input type="file" 
                       class="custom-file-input" 
                       id="edit_soporte" 
                       name="soporte"
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <label class="custom-file-label" for="edit_soporte">
                    {{ $entrada->soporte ? 'Seleccionar nuevo archivo...' : 'Seleccionar archivo...' }}
                </label>
            </div>
            <small class="form-text text-muted">
                Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamaño máximo: 5MB
            </small>
            <div class="invalid-feedback" id="edit-error-soporte"></div>
        </div>

        <!-- Información de cambios -->
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Importante:</strong>
            <ul class="mb-0">
                <li>Los cambios en cantidad y estado afectarán el stock del producto</li>
                <li>Si cambia de producto, el stock se ajustará en ambos productos</li>
                <li>El cambio de estado activará/desactivará el impacto en stock</li>
            </ul>
        </div>

        <!-- Resumen de cambios -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-line mr-2"></i>
                    Impacto en Stock
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Producto Actual:</strong><br>
                        <span class="text-muted">{{ $entrada->producto->nombre ?? 'N/A' }}</span><br>
                        <small>Stock actual: {{ number_format($entrada->producto->stock ?? 0) }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Estado de la Entrada:</strong><br>
                        <span class="badge {{ $entrada->estado ? 'badge-success' : 'badge-secondary' }}">
                            {{ $entrada->estado ? 'Activo' : 'Inactivo' }}
                        </span><br>
                        <small>Cantidad: {{ number_format($entrada->cantidad) }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times mr-1"></i>
            Cancelar
        </button>
        <button type="submit" class="btn btn-warning">
            <i class="fas fa-save mr-1"></i>
            Actualizar Entrada
        </button>
    </div>
</form>

<script>
$(document).ready(function() {
    // Actualizar label del archivo
    $('#edit_soporte').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Seleccionar archivo...');
    });

    // Envío del formulario
    $('#editEntradaForm').on('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.html();
        
        // Deshabilitar botón y mostrar loading
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Actualizando...');
        
        // Limpiar errores anteriores
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        $.ajax({
            url: '{{ route("entradas.update", $entrada->id) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#editEntradaModal').modal('hide');
                    location.reload(); // Recargar la página para mostrar los cambios
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#edit_' + key).addClass('is-invalid');
                        $('#edit-error-' + key).text(value[0]);
                    });
                    toastr.error('Por favor corrija los errores en el formulario');
                } else {
                    toastr.error('Error al actualizar la entrada. Intente nuevamente.');
                }
            },
            complete: function() {
                // Restaurar botón
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // Validación en tiempo real para cantidad
    $('#edit_cantidad').on('input', function() {
        let valor = parseInt($(this).val());
        if (valor < 1) {
            $(this).addClass('is-invalid');
            $('#edit-error-cantidad').text('La cantidad debe ser mayor a 0');
        } else {
            $(this).removeClass('is-invalid');
            $('#edit-error-cantidad').text('');
        }
    });

    // Contador de caracteres para observación
    $('#edit_observacion').on('input', function() {
        let actual = $(this).val().length;
        let maximo = 1000;
        let restantes = maximo - actual;
        
        $(this).next('.form-text').html(`Máximo 1000 caracteres (${restantes} restantes)`);
        
        if (actual > maximo) {
            $(this).addClass('is-invalid');
            $('#edit-error-observacion').text('Ha excedido el límite de caracteres permitido');
        } else {
            $(this).removeClass('is-invalid');
            $('#edit-error-observacion').text('');
        }
    });
});

function eliminarSoporte() {
    if (confirm('¿Está seguro que desea eliminar el archivo de soporte actual?')) {
        $.ajax({
            url: '{{ route("entradas.remove-soporte", $entrada->id) }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Archivo eliminado exitosamente');
                    location.reload();
                }
            },
            error: function(xhr) {
                toastr.error('Error al eliminar el archivo');
            }
        });
    }
}
</script>