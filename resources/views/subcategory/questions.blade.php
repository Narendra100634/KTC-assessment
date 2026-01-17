@extends('layouts.app')
@section('content')
<style>
    .drag-handle {
        cursor: all-scroll;
        font-size: 20px;
        color: #6c757d;
    }

    .ui-sortable-placeholder {
        background: #f8f9fa;
        border: 2px dashed #ccc;
        height: 80px;
        visibility: visible !important;
    } 
</style>
<div class="container-fluid">
    <div class="card">
        <style>
            .option-card {
                display: flex;
                align-items: center;
                border: 1px solid #ddd;
                padding: 8px;
                border-radius: 6px;
                background: #f9f9f9;
            }
            .letter-circle {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: #6c757d;
                color: #fff;
                text-align: center;
                line-height: 32px;
                font-weight: bold;
                margin-right: 10px;
            }
            .letter-circle.is-correct {
                background-color: #28a745;
            }
            .option-text img {
                max-height: 80px;
                margin-top: 5px;
            }
        </style>
        <div class="card-body">
            <div class="row mb-2">
              <div class="col-lg-6">
                <h4 class="mb-3 mt-1 header-title">Module Name - {{ $subcategory->name }}</h4>
              </div><!-- /.col -->
              <div class="text-end col-lg-6">
                <a href="{{ url()->previous() }}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
              </div>
            </div><!-- /.row -->
            @if($questions->count() > 0)
                <div id="sortable-questions">
                    @foreach($questions as $question)
                        <div class="question-item" data-id="{{ $question->id }}">

                            <!-- Question -->
                            <div class="row mb-1 align-items-center">
                                <div class="col-md-8">
                                    <span class="text-muted drag-handle" style="cursor: move;">☰</span>
                                    <strong class="mx-1">Q{{ $loop->iteration }}. {{ $question->question_text }}</strong>

                                    @if($question->question_image)
                                        <img src="{{ asset('questionImage/'.$question->question_image) }}"
                                            class="img-fluid mb-3 ms-3"
                                            style="max-height: 150px;">
                                    @endif
                                </div>
                            </div>

                            <!-- Options -->
                            <div class="row mb-2 ms-4">
                                @for($i = 1; $i <= 4; $i++)
                                    @php
                                        $optionLabel = chr(64 + $i);
                                        $optionText  = data_get($question, "option{$i}_text");
                                        $optionImage = data_get($question, "option{$i}_image");
                                        $selectedClass = ($question->correct_answer == $optionLabel) ? 'is-correct' : '';
                                    @endphp

                                    <div class="col-sm-6 mb-1">
                                        <div class="option-card">
                                            <div class="letter-circle {{ $selectedClass }}">
                                                {{ $optionLabel }}
                                            </div>

                                            <div class="option-text">
                                                {{ $optionText }}

                                                @if($optionImage)
                                                    <img src="{{ asset('optionImage/'.$optionImage) }}"
                                                        class="img-fluid option-img">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <div class="ms-4 mb-2">
                                <small><b>Correct Answer : {{ $question->correct_answer }}</b></small>
                            </div>
                            <hr>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted">No Questions Found</div>
            @endif
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    $(function () {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-center",
            timeOut: 2000
        };       
        $("#sortable-questions").sortable({
            handle: ".drag-handle",
            placeholder: "ui-sortable-placeholder",
            update: function () {
                let order = [];
                $(".question-item").each(function (index) {
                    order.push({
                        id: $(this).data("id"),
                        position: index + 1
                    });
                });
                $.ajax({
                    url: "{{ route('questions.updateOrder', $subcategory->id) }}",
                    type: "POST",
                    data: {
                        order: order,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        // console.log(response);
                        toastr.success('Question order updated successfully!');
                        setTimeout(() => location.reload(), 3000);
                    },
                    error: function () {
                        toastr.error('Failed to update order!');
                    }
                });                
            }
        });
    });
</script>
@endsection


