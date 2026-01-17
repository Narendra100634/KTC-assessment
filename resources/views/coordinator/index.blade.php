@extends('layouts.app')

@section('content')
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body table-responsive">
            <h4 class="mb-3 mt-1 header-title">Manage Assessment</h4>
            <table id="responsive-datatable" class="table table-bordered">
              <thead>
                <tr>
                  <th>KOTS ID</th>
                  <th>Training Module</th>
                  <th>Trainer Name</th>
                  @php
                    $role = Auth::user()->getRoleNames()[0] ?? '';
                  @endphp
                  @if($role == 'Training Coordiantor')
                    <th>Assigned Moderator</th>
                  @else
                    <th>Modeartor Name</th>
                  @endif
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($datas as $data)
                <tr>
                  <td>{{ $data->event_id ? '18' . $data->event_id : '' }}</td>
                  <td>{{ $data->event_title ?? '' }}</td>
                  <td>{{ $data->trainer_name ?? '' }}</td>
                  <td>
                    @if(!empty($data->moderator_name))
                      <span class="assigned-name">{{ $data->moderator_name ? $data->moderator_name : '' }}</span>
                    @elseif(Auth::user()->getRoleNames()[0]=== 'Training Coordiantor' && $data->status_assign_modration == 1)
                      <button type="button" class="btn btn-xs btn-primary assign-trainer-btn" data-bs-toggle="modal" data-bs-target="{{ (Auth::user()->getRoleNames()[0] === 'Training Coordiantor') ? '#assignTrainerModal' : '' }}" data-participant-id="{{ $data->event_id }}" data-module-id="{{ $data->title_master_id }}">Assign moderator</button>
                      @endif                    
                  </td>
                  <td>
                    <a href="{{ route('participants.show', $data->event_id) }}">
                      <i class="fas fa-eye" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ✅ Assign Moderator Modal --}}
<div class="modal fade" id="assignTrainerModal" tabindex="-1" aria-labelledby="assignTrainerModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="assignTrainerModal">Assign Moderator </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('assign.moderator') }}" method="POST">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="module_id" id="moduleId">
            <input type="hidden" name="participant_id" id="participantId">
            <div class="form-group">
              <label for="trainerSelect">Select moderator </label>
              <select name="assign_moderator" id="trainerSelect" class="form-control" required>
                <option value="" selected disabled>Select moderator</option>
              </select>
            </div> 
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
@section('scripts')
  <!-- <script>
    // When the modal opens, insert the participant ID into the hidden field
    document.addEventListener('DOMContentLoaded', function() {
      const assignButtons = document.querySelectorAll('.assign-trainer-btn');
      assignButtons.forEach(button => {
        button.addEventListener('click', function() {
          const participantId = this.getAttribute('data-participant-id');
          document.getElementById('participantId').value = participantId;
          console.log(participantId);
        });
      });
    });
  </script> -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {

    const trainerData = @json($lists);
    const assignButtons = document.querySelectorAll('.assign-trainer-btn');

    assignButtons.forEach(button => {
        button.addEventListener('click', function() {

            const participantId = this.dataset.participantId;
            const moduleId = this.dataset.moduleId;

            document.getElementById('participantId').value = participantId;
            document.getElementById('moduleId').value = moduleId;

            const trainerSelect = document.getElementById('trainerSelect');
            trainerSelect.innerHTML = '<option value="" disabled selected>Select moderator</option>';

            if (trainerData[moduleId]) {
                trainerData[moduleId].forEach(trainer => {
                    const option = document.createElement('option');
                    option.value = trainer.email;
                    // option.textContent = trainer.fullname + ' (' + trainer.level + ')';
                    option.textContent = trainer.fullname;
                    trainerSelect.appendChild(option);
                });
            } else {
                const option = document.createElement('option');
                option.textContent = 'No trainers available';
                option.disabled = true;
                trainerSelect.appendChild(option);
            }
        });
    });

    });
  </script>

@endsection

