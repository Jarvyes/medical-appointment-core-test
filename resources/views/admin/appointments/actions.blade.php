<div class="flex gap-2">
    <a href="{{ route('admin.appointments.show', $appointment) }}" class="btn btn-green" title="Detalles">
        <i class="fa-solid fa-eye"></i>
    </a>

    <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-blue" title="Editar">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>

    <form action="{{ route('admin.appointments.destroy', $appointment) }}" 
          method="POST" 
          id="delete-form-{{ $appointment->id }}">
        @csrf
        @method('DELETE')
        <button type="button" class="btn btn-red" onclick="confirmDelete({{ $appointment->id }})">
            <i class="fa-solid fa-trash-can"></i>
        </button>
    </form>
</div>
