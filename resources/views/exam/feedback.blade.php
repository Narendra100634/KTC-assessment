@extends('layouts.frontend.app')
@section('content')
    <div class="page-content">
        <div class="">
            <div class="row">
                <div class="col-xl-12">                    
                    <div class="card">  
                        @if(!request()->has('feedback'))      
                            <div class="card-header">                       
                                <div class="form-submission">
                                    <i class="fa fa-check main-content__checkmark" id="checkmark"></i>
                                    <h1>Congratulations!</h1>             
                                    <div class="main-content">		
                                        <p data-lead-id="main-content-body" class="thanks">This is to confirm that your assessment has been successfully submitted for evaluation.</p> 
                                        {{-- <a href="{{ route('exam.checkanswer') }}" target="_blank" class="btn btn-danger mt-2 mb-3"> View Assessment Results</a>--}}
                                    </div>                
                                </div>
                                
                            </div>  
                        @endif 
                        <div class="card-body">                                
                            <form id="myForm" role="form" action="{{route('storefeedback')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="participant_id" value="{{ Session::get('participant_data')->participant_id }}">
                                <input type="hidden" name="event_id" value="{{ Session::get('participant_data')->event_id }}">
                                <div class="row">          
                                    <h4>Please complete the feedback form by selecting the appropriate options and sharing your comments where applicable.</h4>                                           
                                    <div class="col-md-12 Language">    
                                        <td>                                            
                                            <label for="language">Language</label>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="language" id="english" class="form-check-input" value="english" checked>
                                                <label for="english" class="radio-inline form-radio-danger">English</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="language" id="hindi" class="form-check-input" value="hindi" >
                                                <label for="hindi" class="radio-inline form-radio-danger">हिन्दी</label>
                                            </div>
                                        </td>
                                    </div>     
                                    <!-- <h4> 
                                        <span class="englishVersion">Assessment of Content: <span>(5 being Very High & 1 being Very Low)</span></span> 
                                        <span class="hindiVersion">सामग्री का मूल्यांकन: <span>(5 बहुत उच्च और 1 बहुत कम)</span></span> -->
                                    </h4>
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">The training content & material was adequate & relevant</span> <span class="hindiVersion">प्रशिक्षण सामग्री और विषयवस्तु पर्याप्त और प्रासंगिक थी।</span> <span class="req">*</span></li>                                                           
                                                </ul>
                                            </div>                                                    
                                            <div class="col-md-5">                                                     
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="training_content" id="training_content1" class="form-check-input" value="1" required>
                                                    <label for="training_content1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="training_content" id="training_content2" class="form-check-input" value="2" required>
                                                    <label for="training_content2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="training_content" id="training_content3" class="form-check-input" value="3" required>
                                                    <label for="training_content3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="training_content" id="training_content4" class="form-check-input" value="4" required>
                                                    <label for="training_content4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="training_content" id="training_content5" class="form-check-input" value="5" required>
                                                    <label for="training_content5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                                    
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">The content was organized and easy to follow</span><span class="hindiVersion">विषयवस्तु व्यवस्थित और समझने में सरल थी।</span> <span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5"> 
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="content_was_organized" id="content_was_organized1" class="form-check-input" value="1" required>
                                                    <label for="content_was_organized1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="content_was_organized" id="content_was_organized2" class="form-check-input" value="2" required>
                                                    <label for="content_was_organized2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="content_was_organized" id="content_was_organized3" class="form-check-input" value="3" required>
                                                    <label for="content_was_organized3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="content_was_organized" id="content_was_organized4" class="form-check-input" value="4" required>
                                                    <label for="content_was_organized4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="content_was_organized" id="content_was_organized5" class="form-check-input" value="5" required>
                                                    <label for="content_was_organized5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">Duration of the training was appropriate</span> <span class="hindiVersion">प्रशिक्षण की अवधि उपयुक्त थी।</span> <span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="duration" id="duration1" class="form-check-input" value="1" required>
                                                    <label for="duration1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="duration" id="duration2" class="form-check-input" value="2" required>
                                                    <label for="duration2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="duration" id="duration3" class="form-check-input" value="3" required>
                                                    <label for="duration3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="duration" id="duration4" class="form-check-input" value="4" required>
                                                    <label for="duration4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="duration" id="duration5" class="form-check-input" value="5" required>
                                                    <label for="duration5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">                                                   
                                        <!-- <h4> 
                                            <span class="englishVersion">Assessment of Trainer: <span>(5 being Very High & 1 being Very Low)</span></span> 
                                            <span class="hindiVersion">प्रशिक्षक का मूल्यांकन: <span>(5 बहुत उच्च और 1 बहुत कम)</span></span>
                                        </h4> -->
                                    </div>                                             
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">The Trainer had knowledge of the subject</span> <span class="hindiVersion">प्रशिक्षक के पास विषय का ज्ञान था।</span> <span class="req">*</span></li>                                                           
                                                </ul>
                                            </div>                                                    
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="knowledge" id="knowledge1" class="form-check-input" value="1" required>
                                                    <label for="knowledge1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="knowledge" id="knowledge2" class="form-check-input" value="2" required>
                                                    <label for="knowledge2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="knowledge" id="knowledge3" class="form-check-input" value="3" required>
                                                    <label for="knowledge3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="knowledge" id="knowledge4" class="form-check-input" value="4" required>
                                                    <label for="knowledge4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="knowledge" id="knowledge5" class="form-check-input" value="5" required>
                                                    <label for="knowledge5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                                
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">Concepts were clearly explained</span><span class="hindiVersion">अवधारणाओं को स्पष्ट रूप से समझाया गया।</span><span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="concepts" id="concepts1" class="form-check-input" value="1" required>
                                                    <label for="concepts1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="concepts" id="concepts2" class="form-check-input" value="2" required>
                                                    <label for="concepts2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="concepts" id="concepts3" class="form-check-input" value="3" required>
                                                    <label for="concepts3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="concepts" id="concepts4" class="form-check-input" value="4" required>
                                                    <label for="concepts4" class="radio-inline form-radio-danger rating-label">Very Good4</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="concepts" id="concepts5" class="form-check-input" value="5" required>
                                                    <label for="concepts5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">My questions were answered to my satisfaction</span> <span class="hindiVersion">मेरे प्रश्नों का संतोषजनक उत्तर दिया गया।</span>  <span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="satisfaction" id="satisfaction1" class="form-check-input" value="1" required>
                                                    <label for="satisfaction1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="satisfaction" id="satisfaction2" class="form-check-input" value="2" required>
                                                    <label for="satisfaction2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="satisfaction" id="satisfaction3" class="form-check-input" value="3" required>
                                                    <label for="satisfaction3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="satisfaction" id="satisfaction4" class="form-check-input" value="4" required>
                                                    <label for="satisfaction4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="satisfaction" id="satisfaction5" class="form-check-input" value="5" required>
                                                    <label for="satisfaction5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                            
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">The trainer demonstrated the safe use of  equipment / technique during the training</span><span class="hindiVersion">प्रशिक्षक ने प्रशिक्षण के दौरान उपकरण/तकनीक का सुरक्षित उपयोग प्रदर्शित किया।</span>  <span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="safe_use_of_equipment" id="safe_use_of_equipment1" class="form-check-input" value="1" required>
                                                    <label for="safe_use_of_equipment1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="safe_use_of_equipment" id="safe_use_of_equipment2" class="form-check-input" value="2" required>
                                                    <label for="safe_use_of_equipment2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="safe_use_of_equipment" id="safe_use_of_equipment3" class="form-check-input" value="3" required>
                                                    <label for="safe_use_of_equipment3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="safe_use_of_equipment" id="safe_use_of_equipment4" class="form-check-input" value="4" required>
                                                    <label for="safe_use_of_equipment4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="safe_use_of_equipment" id="safe_use_of_equipment5" class="form-check-input" value="5" required>
                                                    <label for="safe_use_of_equipment5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">Trainer ensured safety of all participants at all times</span><span class="hindiVersion">प्रशिक्षक ने हर समय सभी प्रतिभागियों की सुरक्षा सुनिश्चित की।</span><span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="participants" id="participants1" class="form-check-input" value="1" required>
                                                    <label for="participants1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="participants" id="participants2" class="form-check-input" value="2" required>
                                                    <label for="participants2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="participants" id="participants3" class="form-check-input" value="3" required>
                                                    <label for="participants3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="participants" id="participants4" class="form-check-input" value="4" required>
                                                    <label for="participants4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="participants" id="participants5" class="form-check-input" value="5" required>
                                                    <label for="participants5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 ratings">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <ul>
                                                    <li><span class="englishVersion">The instructions given by trainer during Practical Training were easy to follow</span><span class="hindiVersion">प्रशिक्षक द्वारा प्रायोगिक प्रशिक्षण के दौरान दिए गए निर्देशों का पालन करना आसान था।</span><span class="req">*</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5">                                                                         
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="instructions" id="instructions1" class="form-check-input" value="1" required>
                                                    <label for="instructions1" class="radio-inline form-radio-danger rating-label">Poor</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="instructions" id="instructions2" class="form-check-input" value="2" required>
                                                    <label for="instructions2" class="radio-inline form-radio-danger rating-label">Average</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="instructions" id="instructions3" class="form-check-input" value="3" required>
                                                    <label for="instructions3" class="radio-inline form-radio-danger rating-label">Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="instructions" id="instructions4" class="form-check-input" value="4" required>
                                                    <label for="instructions4" class="radio-inline form-radio-danger rating-label">Very Good</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" name="instructions" id="instructions5" class="form-check-input" value="5" required>
                                                    <label for="instructions5" class="radio-inline form-radio-danger rating-label">Excellent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                 
                                    <div class="col-md-12">                                                                                    
                                        <h4><span class="englishVersion">Did this training meet your expectations? If your answer is 'No', please mention what can be done better</span><span class="hindiVersion qst">क्या यह प्रशिक्षण आपकी अपेक्षाओं पर खरा उतरा? यदि आपका उत्तर 'नहीं' है, तो कृपया बताएं कि इसे बेहतर बनाने के लिए क्या किया जा सकता है।</span><span class="req">*</span></h4>
                                    </div>                                            
                                    <div class="col-md-12">
                                        <textarea class="thanks" name="training_meet_your_expectations" id="training_meet_your_expectations" cols="170" rows="4" placeholder="" required></textarea>
                                    </div>                                            
                                    <div class="col-md-12">                                                                                        
                                        <h4><span class="englishVersion">How confident do you feel to perform your duties with greater safety after attending this course?</span><span class="hindiVersion qst">इस कोर्स में भाग लेने के बाद, क्या आप अपने कर्तव्यों को अधिक सुरक्षा के साथ निभाने में कितना आत्मविश्वास महसूस करते हैं?</span> <span class="req">*</span></h4>                                                
                                    </div>
                                    <div class="col-md-12">
                                        <textarea class="liked_training thanks" id="perform_your_duties" name="perform_your_duties" cols="170" rows="4" placeholder="" required></textarea>
                                    </div>
                                    <div class="col-md-12">                                                                                        
                                        <h4><span class="englishVersion">Suggestions for Improvement</span><span class="hindiVersion qst">सुधार के सुझाव</span> <span class="req">*</span></h4>                                                
                                    </div>
                                    <div class="col-md-12">
                                        <textarea class="liked_training thanks" id="suggestion" name="suggestion" cols="170" rows="4" placeholder="" required></textarea>                                            </div>
                                    </div>                                       
                                    
                                    <div class="col-md-12 ms-1">
                                        <div class="form-group">                          
                                            <p><span class="englishVersion thanks">We thank you for your feedback. Your valuable opinion will help us serve you better.</span><span class="hindiVersion">हम आपके फीडबैक के लिए धन्यवाद देते हैं। आपकी मूल्यवान राय हमें और बेहतर सेवा प्रदान करने में मदद करेगी।</span></p>
                                        </div>
                                    </div>    
                                    <div class="col-md-12 ms-2">                                           
                                        <div class="g-recaptcha" data-sitekey="6LcsSNwZAAAAALEpUkvU2wzIbgS47qLvVmYfN-EB"> </div>	
                                        <div><span class="error" id="error_captcha"></span></div>                                            
                                    </div>                          
                                    <div class="box-footer11 ms-2">
                                        <button class="btn btn-danger subthanks" name="submit">Submit</button>
                                    </div>
                                </div>
                            </form>                                                           
                        </div>                           
                    </div>                    
                </div>
            </div>                   
        </div> 
    </div>      
@endsection 
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const translations = {
            english: ["Poor", "Average", "Good", "Very Good", "Excellent"],
            hindi: ["खराब", "सामान्य", "अच्छा", "उत्तम", "अति उत्तम"]
        };

        function updateRatings(language) {
            const labels = document.querySelectorAll('.rating-label');
            labels.forEach((label, index) => {
                label.innerText = translations[language][index % 5];
            });
        }

        // Default language
        updateRatings('english');

        // Language change handler
        document.querySelectorAll('input[name="language"]').forEach(radio => {
            radio.addEventListener('change', function () {
                updateRatings(this.value);
            });
        });

    });
</script>
