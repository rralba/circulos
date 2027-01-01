<div class="form-group">
        {{ Form::label('name', 'Nombre') }}
	{{ Form::text('name', isset($Role) ? $Role->label : null, ['class' => 'form-control', 'id' => 'name']) }}
    </div>
    <div class="form-group">
            {{ Form::label('slug', 'URL amigable') }}
	    {{ Form::text('slug', isset($Role) ? $Role->slug : null, ['class' => 'form-control', 'id' => 'slug']) }}
        </div>
        <div class="form-group">
                {{ Form::label('description', 'Descripcion') }}
                {{ Form::textarea('description', null, ['class' => 'form-control']) }}
            </div>
            <hr>    
            <h3>Permiso especial</h3>
            <div class="form-group">
    <label>
        {{ Form::radio(
            'special',
            'all-access',
            isset($Role) && $Role->special === 'all-access'
        ) }}
        Acceso total
    </label>

    <label>
        {{ Form::radio(
            'special',
            'no-access',
            isset($Role) && $Role->special === 'no-access'
        ) }}
        Ningún acceso
    </label>
</div>
            <hr>
    <h3>Lista de permisos</h3>
    <div class="form-group">
        <ul class="list-unstyled">
            @foreach ($permissions as $permission)
    <li>
        <label>
            {{ Form::checkbox(
                'permissions[]',
                $permission->id,
                isset($Role) && $Role->permissions->contains('id', $permission->id)
            ) }}

            {{ $permission->label }}

            <em>({{ $permission->description ?: 'N/A' }})</em>
        </label>
    </li>
@endforeach
        </ul>
    </div>
    <div class="form-group">
        {{ Form::submit('Guardar', ['class' => 'btn btn-sm btn-primary']) }}
    </div>
