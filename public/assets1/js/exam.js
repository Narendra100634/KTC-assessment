

    // Form validation to ensure photo was captured
    $('#photoForm').submit(function(e) {
        if (!image.value) {
            alert('Please capture a photo before submitting.');
            e.preventDefault(); // Prevent form submission
        }
    });
    var loadFile = function (event) {
        var image = document.getElementById("output");
        image.src = URL.createObjectURL(event.target.files[0]);
    };
    Webcam.set({
        width: 320,
        height: 250,
        // image_format: 'jpg',
        // jpeg_quality: 10000
        image_format: 'jpeg',
        jpeg_quality: 5500,
    });
    Webcam.attach('#my_camera');


    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            $(".image-tag").val(data_uri);               
            document.getElementById('results').innerHTML = '<img id="captured" class="profile-img" src="'+data_uri+'"/>';
        } );
    }

    function camraOff(){
        Webcam.reset();
        
    }

