
<div style="overflow-x: auto; width: 100%;" class="tableFixHead">
    <table border="1" cellpadding="5" cellspacing="0" style="min-width:800px; border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="2">Task & Activity</th>
                @foreach ($participants as $participant)
                    <th>{{ $participant->participant_name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($assessments as $taskName => $activities)
                {{-- Task Row --}}  
                <tr>
                    <td colspan="{{count($participants)+ 2 }} "><span class="task-name"><span>Task: </span>{{ $taskName }}</span></td>
                </tr>
                {{-- Activities under Task --}}
                @foreach ($activities as $activityName => $details)
                    <tr>
                        <td colspan="2">{{ $activityName }}</td>
                        @foreach ($participants as $participant)
                            @php
                                $participantStatus = $details->firstWhere('participant_id', $participant->id)?->re_status1 ?? '0';
                            @endphp
                            <td>
                                <span class="{{ ($participantStatus == 1) ? 'text-success' : 'text-danger' }}"> {{ ($participantStatus == 1) ? 'A' : 'NYA' }}</span> 
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>