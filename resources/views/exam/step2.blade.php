@extends('layouts.frontend.app')
@section('content')       
    <div class="page-content">
        @php 
            if($lang1->name == "Hindi"){
                $optYes = 'हां';
                $optNo = 'नहीं';
            }elseif($lang1->name == "English"){
                $optYes = 'Yes';
                $optNo = 'No';
            }
        @endphp 
        <div class="page-container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mt-3">  
                        <h3 class="mb-2">{!! $health->name !!}</h3>       
                        <form action="{{ route('storePhoto') }}" method="POST" class="needs-validation" novalidate>
                            @csrf                                     
                                <input type="hidden" name="health_declaration_id" value="{{ $health->id }}">   
                                <p class="header-title">{!! $health->declaration_text !!}</p>
                                <table class="tbl-head">                                            
                                    @if($lang1->name == 'English')
                                        <tr>
                                            <th>The following condition could pose a risk when you actively participate in training</th>                                                
                                            <th>Yes / No</th>
                                        </tr>                                               
                                    @else
                                        <tr>
                                            <th>जब आप सक्रिय रूप से प्रशिक्षण में भाग लेते हैं तो निम्नलिखित स्थिति जोखिम पैदा कर सकती है</th>                                                
                                            <th>हां / नहीं</th>
                                        </tr>                                                    
                                    @endif
                                    <tr>                                                                                     
                                        <td> <label for="">1. {!! $health->q1 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer1" id="health_declaration_answer11" value="1" class="form-check-input"  required>
                                                <label for="health_declaration_answer11" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer1" id="health_declaration_answer10" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer10" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>   
                                    </tr>
                                    <tr>
                                        <td><label for="">2. {!! $health->q2 !!}</label></td>
                                        <td>                                            
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer2" id="health_declaration_answer21" value="1" class="form-check-input"  required>
                                                <label for="health_declaration_answer21" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer2" id="health_declaration_answer20" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer20" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr> 
                                    <tr>
                                        <td><label for="">3. {!! $health->q3 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer3" id="health_declaration_answer31" value="1" class="form-check-input"  required>
                                                <label for="health_declaration_answer31" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer3" id="health_declaration_answer30" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer30" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr> 
                                    <tr>
                                        <td><label for="">4. {!! $health->q4 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer4" value="1" id="health_declaration_answer41" class="form-check-input"  required>
                                                <label for="health_declaration_answer41" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer4" value="0" id="health_declaration_answer40" class="form-check-input" required>
                                                <label for="health_declaration_answer40" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">5. {!! $health->q5 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer5" id="health_declaration_answer51" value="1" class="form-check-input"  required>
                                                <label for="health_declaration_answer51" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer5" id="health_declaration_answer50" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer50" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr>                                          
                                    <tr>
                                        <td><label for="">6. {!! $health->q6 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer6" id="health_declaration_answer61" value="1" class="form-check-input" required>
                                                <label for="health_declaration_answer61" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer6" id="health_declaration_answer60" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer60" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">7. {!! $health->q7 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer7" id="health_declaration_answer71" value="1" class="form-check-input" value="1" required>
                                                <label for="health_declaration_answer71" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer7" id="health_declaration_answer70" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer70" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">8. {!! $health->q8 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer8" id="health_declaration_answer81" value="1" class="form-check-input" required>
                                                <label for="health_declaration_answer81" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer8" id="health_declaration_answer80" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer80" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">9. {!! $health->q9 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer9" id="health_declaration_answer91" value="1" class="form-check-input" required>
                                                <label for="health_declaration_answer91" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer9" id="health_declaration_answer90" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer90" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                            
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">10. {!! $health->q10 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer10" id="health_declaration_answer101" value="1" class="form-check-input" required>
                                                <label for="health_declaration_answer101" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer10" id="health_declaration_answer100" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer100" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>
                                            
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">11. {!! $health->q11 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer11" id="health_declaration_answer111" value="1" class="form-check-input" required>
                                                <label for="health_declaration_answer111" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer11" id="health_declaration_answer110" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer110" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>                                                    
                                        </td>                                               
                                    </tr>
                                    <tr>
                                        <td><label for="">12. {!! $health->q12 !!}</label></td>
                                        <td>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer12" id="health_declaration_answer121" value="1" class="form-check-input"  required>
                                                <label for="health_declaration_answer121" class="radio-inline form-radio-danger">{{$optYes}}</label>
                                            </div>
                                            <div class="form-check form-check-inline form-radio-danger">
                                                <input type="radio" name="health_declaration_answer12" id="health_declaration_answer120" value="0" class="form-check-input" required>
                                                <label for="health_declaration_answer120" class="radio-inline form-radio-danger">{{$optNo}}</label>
                                            </div>                                                    
                                        </td>                                               
                                    </tr>
                                </table>
                            
                            @if($lang1->name == 'English')
                                <div class="mt-3">
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck1" required="">
                                            <label for="invalidCheck1">I hereby confirm that I have read and understood the above-listed risks and potentially life-threatening medical conditions and that I am physically and medically fit to participate in Training.</label>
                                            <div class="invalid-feedback"> You must agree before submitting.</div>
                                        </div>
                                    </div> 
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck2" required="">
                                            <label for="invalidCheck2">I hereby confirm that there is no factor that will inhibit or affect my participation in Training.</label>
                                            <div class="invalid-feedback"> You must agree before submitting.</div>
                                        </div>
                                    </div> 
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck3" required="">
                                            <label  for="invalidCheck3">I agree to follow all instructions from the appointed Instructor for the duration of the Training.</label>
                                            <div class="invalid-feedback"> You must agree before submitting.</div>
                                        </div>
                                    </div>                                            
                                    <div class="form-check form-checkbox-danger">
                                        <input type="checkbox" class="form-check-input" id="invalidCheck4" required="">
                                        <label for="invalidCheck4">I hereby agree, if there is any doubt regarding my medical fitness, the training provider will stop the training and seek a physician's advice.</label>
                                        <div class="invalid-feedback"> You must agree before submitting.</div>
                                    </div>                                             
                                </div> 
                            @else   
                                <div class="mt-3">
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck11" required="">
                                            <label for="invalidCheck11">मैं एतद्द्वारा पुष्टि करता हूँ कि मैंने ऊपर सूचीबद्ध जोखिमों और संभावित रूप से जीवन-धमकाने वाली चिकित्सा स्थितियों को पढ़ और समझ लिया है और मैं प्रशिक्षण में भाग लेने के लिए शारीरिक और चिकित्सकीय रूप से स्वस्थ हूँ।</label>
                                            <div class="invalid-feedback"> सबमिट करने से पहले आपको सहमत होना होगा.</div>
                                        </div>
                                    </div> 
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck22" required="">
                                            <label for="invalidCheck22">मैं इस बात की पुष्टि करता हूँ कि ऐसा कोई भी कारक नहीं है जो प्रशिक्षण में मेरी भागीदारी को बाधित या प्रभावित करेगा।</label>
                                            <div class="invalid-feedback"> सबमिट करने से पहले आपको सहमत होना होगा.</div>
                                        </div>
                                    </div> 
                                    <div class="mb-2">
                                        <div class="form-check form-checkbox-danger">
                                            <input type="checkbox" class="form-check-input" id="invalidCheck33" required="">
                                            <label for="invalidCheck33">मैं प्रशिक्षण की अवधि के दौरान नियुक्त प्रशिक्षक के सभी निर्देशों का पालन करने के लिए सहमत हूं।</label>
                                            <div class="invalid-feedback"> सबमिट करने से पहले आपको सहमत होना होगा.</div>
                                        </div>
                                    </div>                                            
                                    <div class="form-check form-checkbox-danger">
                                        <input type="checkbox" class="form-check-input" id="invalidCheck44" required="">
                                        <label  for="invalidCheck44">मैं इस बात से सहमत हूं: यदि मेरी चिकित्सा योग्यता के संबंध में कोई संदेह हो, तो प्रशिक्षण प्रदाता प्रशिक्षण रोक देगा और चिकित्सक की सलाह लेगा।</label>
                                        <div class="invalid-feedback"> सबमिट करने से पहले आपको सहमत होना होगा.</div>
                                    </div>                                             
                                </div> 
                            @endif 
                            <div class="mt-2">                                
                                <button type="submit" class="btn btn-danger">Next</button>
                            </div>                                        
                        </form>
                    </div>
                </div>
            </div>                   
        </div>
    </div>
@endsection  
