<?php

namespace App\Services;

use App\Models\ParticipantData;
use App\Models\EventDetail;
use App\Models\Activity;
use App\Models\Activitymodule;
use App\Models\Task;
use App\Models\PracticalAssessmentDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class ParticipantTaskService
{
    /*public function getParticipantTaskData($eventId,$tid,$direction)
    {
        $trainerId = Auth::id();
        $participantdatas = ParticipantData::where('event_id', $eventId)->where('trainer_id', $trainerId)->get();
        $allHaveImages = $participantdatas->every(fn($p) => !is_null($p->image));

        foreach ($participantdatas as $participant) {
            // $participant->checksum = PracticalAssessmentDetail::where([['event_id', $eventId],['participant_id', $participant->id],])->whereNotNull('re_status1')->exists();

            // $participant->checksum = PracticalAssessmentDetail::where('event_id', $eventId)
            // ->where('participant_id', $participant->id)
            // ->where(function ($q) {
            //     $q->where('re_status1', 1)                               // completed normally
            //     ->orWhere(function ($q2) {                             // or re_status1 = 0 AND evidence exists
            //         $q2->where('re_status1', 0)
            //             ->where(function ($ev) {
            //                 $ev->whereNotNull('avidance1')
            //                     ->orWhereNotNull('avidance2')
            //                     ->orWhereNotNull('avidance3');
            //             });
            //     });
            // })
            // ->exists();



        }
        $participantRemanings = ParticipantData::where('event_id', $eventId)->whereNull('trainer_id')->get();
        $eventDetail = EventDetail::where('event_id', $eventId)->first();        

        if (!$eventDetail) {
            return [
                'error' => 'Event details not found.'
            ];
        }

        $activityIds = Activitymodule::where('subcategory_id', $eventDetail->title_master_id)->pluck('activity_id')->toArray();
        $taskIds = Activity::whereIn('id', $activityIds)->orderBy('task_id')->pluck('task_id')->unique()->toArray();
        
        if (!is_array($taskIds)) {
            $taskIds = [$taskIds];
        }

        $nddata = [];
        foreach ($participantdatas as $participant) {
            // $incomplete = PracticalAssessmentDetail::where('event_id', $eventId)->where('participant_id', $participant->id)->whereIn('activity_id', $activityIds)->whereIn('task_id', $taskIds)->whereNull('re_status1')->first();

            $incomplete = PracticalAssessmentDetail::where('event_id', $eventId)
            ->where('participant_id', $participant->id)
            ->whereIn('activity_id', $activityIds)
            ->whereIn('task_id', $taskIds)
            ->where(function ($q) {
                $q->whereNull('re_status1')                              // not evaluated at all
                ->orWhere(function ($q2) {                             // OR evaluated as 0 without evidence
                    $q2->where('re_status1', 0)
                        ->whereNull('avidance1')
                        ->whereNull('avidance2')
                        ->whereNull('avidance3');
                });
            })
            ->first();

            if ($incomplete) {
                $nddata[] = $incomplete->task_id;
            }
        }

        $activityTasks = collect();
        if (!empty($nddata)) {
            sort($taskIds);
            $tid = (int) $tid;
            $currentIndex = array_search($tid, $taskIds);
            if ($currentIndex === false) {            
                $smallest = min($nddata);
            } else {
                if ($direction === 'next' && isset($taskIds[$currentIndex + 1])) {
                    $smallest = $taskIds[$currentIndex + 1];
                } elseif ($direction === 'prev' && isset($taskIds[$currentIndex - 1])) {
                    $smallest = $taskIds[$currentIndex - 1];
                } else {
                    $smallest = $tid;
                }
            }
            $activityTasks = Activity::whereIn('id', $activityIds)->where('task_id', $smallest)->orderBy('task_id', 'ASC')->get();

            if ($activityTasks->isNotEmpty()) {
                $task = Task::select('name','id as taskid')->where('id', $smallest)->first();
                $activityTasks['task'] = $task;
            }
        }
        // $checkActivitystart = PracticalAssessmentDetail::where('event_id', $eventId)->where('trainer_id', $trainerId)->whereNotNull('re_status1')->exists() ? 1 : 0;
        $checkActivitystart = PracticalAssessmentDetail::where('event_id', $eventId)
        ->where('trainer_id', $trainerId)
        ->where(function ($q) {
            $q->where('re_status1', 1)
            ->orWhere(function ($q2) {
                $q2->where('re_status1', 0)
                    ->where(function ($ev) {
                        $ev->whereNotNull('avidance1')
                            ->orWhereNotNull('avidance2')
                            ->orWhereNotNull('avidance3');
                    });
            });
        })
        ->exists();

        return compact('participantdatas','participantRemanings','eventDetail','activityTasks','checkActivitystart','allHaveImages');
    }*/ //show camra functionality with NYA and without submiting avidance


    public function getParticipantTaskData($eventId, $tid, $direction)
    {

        $trainerId = Auth::id();
        // $participantdatas = ParticipantData::where('event_id', $eventId)->where('trainer_id', $trainerId)->get();
        // $allHaveImages = $participantdatas->every(fn($p) => !is_null($p->image));
        
        // $participantdatas = ParticipantData::where('event_id', $eventId)->where('trainer_id', $trainerId)->whereNull('participant_reason')->get();
        $participantdatas = ParticipantData::where('event_id', $eventId)->where('trainer_id', $trainerId)->where('participant_status','=', 'present')->get();
       
        $allHaveImages = $participantdatas->isNotEmpty() && $participantdatas->every(fn($p) => !is_null($p->image));

        foreach ($participantdatas as $participant) {
            $participant->checksum = PracticalAssessmentDetail::where('event_id', $eventId)->where('participant_id', $participant->id)
                ->where(function ($q) {
                    $q->where('re_status1', 1)
                    ->orWhere(function ($q2) {
                        $q2->where('re_status1', 0)
                            ->whereNotNull('avidance1')
                            ->whereNotNull('avidance2')
                            ->whereNotNull('avidance3');
                    });
                })
                ->exists();
        }

        $participantRemanings = ParticipantData::where('event_id', $eventId)->whereNull('trainer_id')->get();
        $eventDetail = EventDetail::where('event_id', $eventId)->first();
        if (!$eventDetail) {
            return [
                'error' => 'Event details not found.'
            ];
        }
        $activityIds = Activitymodule::where('subcategory_id', $eventDetail->title_master_id)->pluck('activity_id')->toArray();
        // $taskIds = Activity::whereIn('id', $activityIds)->orderBy('task_id')->pluck('task_id')->unique()->toArray();

        $taskIds = Activity::join('activitymodules', 'activities.id', '=', 'activitymodules.activity_id')
        ->where('activitymodules.subcategory_id', $eventDetail->title_master_id)
        ->orderBy('activitymodules.task_sequence', 'ASC')
        ->orderBy('activitymodules.activity_sequence', 'ASC')
        ->pluck('activities.task_id')
        ->unique()
        ->toArray();


        $nddata = [];
        foreach ($participantdatas as $participant) {
            $incomplete = PracticalAssessmentDetail::where('event_id', $eventId)
                ->where('participant_id', $participant->id)
                ->whereIn('activity_id', $activityIds)
                ->whereIn('task_id', $taskIds)
                ->where(function ($q) {                        
                    $q->whereNull('re_status1')
                    ->orWhere(function ($q2) {
                        $q2->where('re_status1', 0)
                            ->where(function ($ev) {
                                $ev->whereNull('avidance1')
                                    ->orWhereNull('avidance2')
                                    ->orWhereNull('avidance3');
                            });
                    });
                })
                ->first();
            if ($incomplete) {
                $nddata[] = $incomplete->task_id;
            }
        }
        $activityTasks = collect();
        /*if (!empty($nddata)) {
            sort($taskIds);
            $tid = (int) $tid;
            $currentIndex = array_search($tid, $taskIds);
            if ($currentIndex === false) {
                $smallest = min($nddata);
            } else {
                if ($direction === 'next' && isset($taskIds[$currentIndex + 1])) {
                    $smallest = $taskIds[$currentIndex + 1];
                } elseif ($direction === 'prev' && isset($taskIds[$currentIndex - 1])) {
                    $smallest = $taskIds[$currentIndex - 1];
                } else {
                    $smallest = $tid;
                }
            }
            
            $activityTasks = Activity::whereIn('id', $activityIds)->where('task_id', $smallest)->orderBy('task_id', 'ASC') ->get();

           

            if ($activityTasks->isNotEmpty()) {
                $task = Task::select('name','id as taskid')->where('id', $smallest) ->first();
                $activityTasks['task'] = $task;
            }
        }*/ /// this code comment By Narendra Singh  because of the task and activity sorting from backend

        if (!empty($nddata)) {

            // $tid = (int) $tid;
            // $currentIndex = array_search($tid, $taskIds);
            
            // // Determine target task ID based on ordering
            // if ($currentIndex === false) {
            //     // If current task not found, default to first task in order
            //     $targetTaskId = $taskIds[0] ?? null;
            // } else {
            //     if ($direction === 'next' && isset($taskIds[$currentIndex + 1])) {
            //         $targetTaskId = $taskIds[$currentIndex + 1];
            //     } elseif ($direction === 'prev' && isset($taskIds[$currentIndex - 1])) {
            //         $targetTaskId = $taskIds[$currentIndex - 1];
            //     } else {
            //         // Stay on the same task if no next/prev exists
            //         $targetTaskId = $tid;
            //     }
            // }

            /********************************/            
            $tid = (int) $tid;

            // Ensure $taskIds is an array with at least one element
            if (empty($taskIds) || !is_array($taskIds)) {
                $targetTaskId = null;
            } else {
              
                $currentIndex = array_search($tid, $taskIds, true);
                if ($currentIndex === false) {
                    $targetTaskId = $taskIds[0];
                } else {
                    if ($direction === 'next') {                        
                        $values = array_values($taskIds);     
                        $index  = array_search($tid, $values);
                        $targetTaskId = ($index !== false && isset($values[$index + 1]))  ? $values[$index + 1] : null;
                    } elseif ($direction === 'prev') {
                        $values = array_values($taskIds);    
                        $index  = array_search($tid, $values);
                        $targetTaskId = ($index !== false && isset($values[$index - 1]))  ? $values[$index - 1] : null;
                        // dd($targetTaskId);
                    } else {
                       
                        $targetTaskId = $taskIds[$currentIndex];
                    }
                }
            }

            if ($targetTaskId !== null) {
                $activityTasks = Activity::whereIn('id', $activityIds)->where('task_id', $targetTaskId)->orderBy('task_id', 'ASC')->get();
                if ($activityTasks->isNotEmpty()) {
                    $task = Task::select('name', 'id as taskid')->where('id', $targetTaskId)->first();
                    $activityTasks['task'] = $task;
                }
            }
        }
        $checkActivitystart = PracticalAssessmentDetail::where('event_id', $eventId)
        ->where('trainer_id', $trainerId) ->where(function ($q) {
            $q->where('re_status1', 1)
            ->orWhere(function ($q2) {
                $q2->where('re_status1', 0)
                    ->whereNotNull('avidance1')
                    ->whereNotNull('avidance2')
                    ->whereNotNull('avidance3');
            });

        })
        ->exists() ? 1 : 0;
        return compact( 'participantdatas', 'participantRemanings', 'eventDetail', 'activityTasks','checkActivitystart', 'allHaveImages','taskIds');
    }


    public function getNextTask($eventId, $participantId, $currentTaskId)
    {
        dd(111111111111111111);
        $participantdata = ParticipantData::find($participantId);
        $eventDetail = EventDetail::where('event_id', $eventId)->first();
        $activityIds = Activitymodule::where('subcategory_id', $eventDetail->title_master_id)->pluck('activity_id');
        $taskIds = Activity::whereIn('id', $activityIds)->orderBy('task_id')->pluck('task_id')->unique()->values();
        // Get index of current task and fetch the next one
        $currentIndex = $taskIds->search((int) $currentTaskId);
        $nextTaskId = $taskIds->get($currentIndex + 1);
        $activityTasks = collect();
        if ($nextTaskId) {
            $activityTasks = Activity::whereIn('id', $activityIds)
                ->where('task_id', $nextTaskId)
                ->get();

            $task = Task::select('name', 'id as taskid')->find($nextTaskId);
            $activityTasks['task'] = $task;
        }
        return compact('participantdata', 'activityTasks');
    }

}
