@extends('layouts.app-banner')
@section('content')
	
<div>
  <h3>Translator 1</h3>
  <textarea id="input1" placeholder="Enter text here"></textarea>
  <select id="language1">
    <option value="en">English</option>
    <option value="es">Spanish</option>
    <!-- Add other languages as needed -->
  </select>
  <button onclick="translateText1()">Translate</button>
  <div id="output1"></div>
</div>

<div>
  <h3>Translator 2</h3>
  <textarea id="input2" placeholder="Enter text here"></textarea>
  <select id="language2">
    <option value="en">English</option>
    <option value="fr">French</option>
    <!-- Add other languages as needed -->
  </select>
  <button onclick="translateText2()">Translate</button>
  <div id="output2"></div>
</div>
<script>
function translateText1() {
    const text = document.getElementById('input1').value;
    const targetLang = document.getElementById('language1').value;

    fetch(`https://translation.googleapis.com/language/translate/v2?key=YOUR_API_KEY`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            q: text,
            target: targetLang
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('output1').innerText = data.data.translations[0].translatedText;
    })
    .catch(error => console.error('Error:', error));
}

function translateText2() {
    const text = document.getElementById('input2').value;
    const targetLang = document.getElementById('language2').value;

    fetch(`https://translation.googleapis.com/language/translate/v2?key=YOUR_API_KEY`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            q: text,
            target: targetLang
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('output2').innerText = data.data.translations[0].translatedText;
    })
    .catch(error => console.error('Error:', error));
}

</script>

@endsection