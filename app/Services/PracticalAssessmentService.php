<?php
namespace App\Services;

use App\Models\PracticalAssessmentDetail;
use App\Models\EventDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PracticalAssessmentService
{
    public function storeActivities(Request $request, $eventId)
    {
        // $activities = json_decode($request->input('activities'), true);
        // $event = EventDetail::select('event_title')->where('event_id', $eventId)->first();
        // $eventName = $event ? $event->event_title : '';
        // $trainerId = Auth::id();

        // foreach ($activities as $activity) {
        //     $model = PracticalAssessmentDetail::where([
        //         ['event_id', $eventId],
        //         ['activity_id', $activity['activity_id']],
        //         ['participant_id', $activity['participant_id']],
        //     ])->first();

        //     if (!$model) continue;

        //     $model->re_status1 = $activity['status'];
        //     $model->trainer_id = $trainerId;

        //     if ($request->hasFile("files.{$activity['activity_id']}")) {
        //         $file = $request->file("files.{$activity['activity_id']}");
        //         $imageName = time() . '.' . $file->getClientOriginalExtension();
        //         $imagePath = public_path("uploads/{$imageName}");
        //         $file->move(public_path('uploads'), $imageName);

        //         if ($this->addWatermark($imagePath, $eventName)) {
        //             foreach (['avidance1', 'avidance2', 'avidance3'] as $field) {
        //                 if (is_null($model->$field)) {
        //                     $model->$field = $imageName;
        //                     break;
        //                 }
        //             }
        //         }
        //     }
        //     $model->save();
        // }
        
        $activities = json_decode($request->input('activities'), true);

        if (empty($activities) || !is_array($activities)) {
            return response()->json(['message' => 'Invalid activities data.'], 400);
        }

        $event = EventDetail::select('event_title')->where('event_id', $eventId)->first();
        $eventName = $event ? $event->event_title : '';
        $trainerId = Auth::id();

        foreach ($activities as $activity) {          
            if (!isset($activity['activity_id'], $activity['participant_id'], $activity['status'])) {
                continue; 
            }

            $model = PracticalAssessmentDetail::firstOrNew([
                'event_id' => $eventId,
                'activity_id' => $activity['activity_id'],
                'participant_id' => $activity['participant_id'],
            ]);

            $model->re_status1 = $activity['status'];
            $model->trainer_id = $trainerId;

            // Check if file exists for this activity
            if ($request->hasFile("files.{$activity['activity_id']}")) {
                $file = $request->file("files.{$activity['activity_id']}");
                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Store file in 'uploads' directory
                $file->move(public_path('uploads'), $imageName);
                $imagePath = public_path("uploads/{$imageName}");

                // Apply watermark
                if (method_exists($this, 'addWatermark') && $this->addWatermark($imagePath, $eventName)) {
                    foreach (['avidance1', 'avidance2', 'avidance3'] as $field) {
                        if (empty($model->$field)) {
                            $model->$field = $imageName;
                            break;
                        }
                    }
                }
            }

            $model->save();
        }
    }

    private function addWatermark($imagePath, $eventName)
    {
        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        $currentDateTime = date('Y-m-d H:i:s');
        $watermarkText = $eventName . ' | ' . $currentDateTime;

        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $imgResource = imagecreatefromjpeg($imagePath);
                break;
            case 'png':
                $imgResource = imagecreatefrompng($imagePath);
                break;
            default:
                return false;
        }

        $fontSize = 5;
        $fontWidth = imagefontwidth($fontSize);
        $fontHeight = imagefontheight($fontSize);
        $margin = 10;
        $imageWidth = imagesx($imgResource);
        $imageHeight = imagesy($imgResource);
        $maxCharsPerLine = floor(($imageWidth - 2 * $margin) / $fontWidth);

        $wrappedText = wordwrap($watermarkText, $maxCharsPerLine, "\n");
        $lines = explode("\n", $wrappedText);
        $totalTextHeight = count($lines) * $fontHeight;
        $startY = $imageHeight - $totalTextHeight - $margin;

        $shadowColor = imagecolorallocatealpha($imgResource, 0, 0, 0, 60);
        $textColor = imagecolorallocate($imgResource, 255, 255, 255);

        foreach ($lines as $i => $line) {
            $lineWidth = strlen($line) * $fontWidth;
            $x = $imageWidth - $lineWidth - $margin;
            $y = $startY + ($i * $fontHeight);
            imagestring($imgResource, $fontSize, $x + 1, $y + 1, $line, $shadowColor);
            imagestring($imgResource, $fontSize, $x, $y, $line, $textColor);
        }

        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($imgResource, $imagePath);
                break;
            case 'png':
                imagepng($imgResource, $imagePath);
                break;
        }

        imagedestroy($imgResource);
        return true;
    }
}
