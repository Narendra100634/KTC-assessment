<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Dear Trainer {{ $userName ? $userName :'' }},</p>    
    <span>The moderation process of KOTS No {{ $event_id? $event_id : '' }} has the following remarks:</span><br><br>
    <span><b>{!! $content ? $content :'' !!}</b></span><br><br>
    <!-- Login Redirect Link -->
        <a href="{{route('participant.details',$participant_id)}}"
        style="display:inline-block;
                padding:10px 20px;
                background-color:#007bff;
                color:#ffffff;
                text-decoration:none;
                border-radius:5px;"
        target="_blank">
            Click here to Login
        </a>
        <br><br>
    <span>Regards,</span><br>
    <span>{{ $commentToUser ? $commentToUser : '' }}</span>
</body>
</html>


