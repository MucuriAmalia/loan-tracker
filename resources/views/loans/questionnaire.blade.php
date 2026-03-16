@extends('layouts.app')

@section('content')
<h1>Loan Questionnaire: {{ $loan->account_name }} ({{ $loan->account_id }})</h1>

@if(session('success'))
    <div style="color:green;">{{ session('success') }}</div>
@endif

<div id="questionnaire-card" style="max-width:700px; margin:auto; padding:20px; border:1px solid #ccc; border-radius:8px; background:#f9f9f9;">
    <form method="POST" enctype="multipart/form-data" id="questionnaire-form">
        @csrf

        @foreach($sections as $step => $section)
        <div class="question-step" data-step="{{ $step }}" style="{{ $step > 1 ? 'display:none;' : '' }}">
            <h3>{{ $step }}. {{ $section['title'] }}</h3>
            {!! $section['fields'] !!}

            <div style="text-align:right; margin-top:10px;">
                <button type="button" class="save-section-btn" data-step="{{ $step }}" data-section="{{ $section['key'] }}">
                    Save Section
                </button>
            </div>
        </div>
        @endforeach

        <div style="margin-top:20px; text-align:right;">
            <button type="button" id="prev-btn" style="display:none;">Previous</button>
            <button type="button" id="next-btn">Next</button>
            <button type="submit" id="submit-btn" style="display:none;">Save All</button>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.save-section-btn').forEach(btn=>{
    btn.addEventListener('click', function(){
        const step = this.dataset.step;
        const section = this.dataset.section;
        const formData = new FormData();

        formData.append('section', section);

        // Collect inputs inside this step
        document.querySelector(`.question-step[data-step="${step}"]`).querySelectorAll('input, select, textarea').forEach(input=>{
            if(input.type === 'file'){
                if(input.files[0]) formData.append(input.name, input.files[0]);
            } else {
                formData.append(input.name, input.value);
            }
        });

        fetch('{{ url("/loan/".$loan->id."/questionnaire/save-section") }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                alert('Section saved!');
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
@endsection

<script>
let currentStep = 1;
const totalSteps = 7;

const showStep = (step) => {
    document.querySelectorAll('.question-step').forEach(div => div.style.display = 'none');
    document.querySelector(`.question-step[data-step="${step}"]`).style.display = 'block';

    document.getElementById('prev-btn').style.display = step > 1 ? 'inline-block' : 'none';
    document.getElementById('next-btn').style.display = step < totalSteps ? 'inline-block' : 'none';
    document.getElementById('submit-btn').style.display = step === totalSteps ? 'inline-block' : 'none';
};

document.getElementById('next-btn').addEventListener('click', ()=>{ currentStep++; showStep(currentStep); });
document.getElementById('prev-btn').addEventListener('click', ()=>{ currentStep--; showStep(currentStep); });

showStep(currentStep);
</script>
@endsection