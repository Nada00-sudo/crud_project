<!DOCTYPE html>
<html>
<head>
    <title>Show</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        .box { background:white; padding:20px; width:400px; margin:auto; }
        p { margin:10px 0; }
        a { display:block; margin-top:10px; text-align:center; background:#007bff; color:white; padding:8px; text-decoration:none; }
    </style>
</head>
<body>

<div class="box">
<h2>Détails du contact</h2>
<p>First: {{ $contact->first_name }}</p>
<p>Last: {{ $contact->last_name }}</p>
<p>Email: {{ $contact->email }}</p>
<p>Job: {{ $contact->job_title }}</p>
<p>City: {{ $contact->city }}</p>
<p>Country: {{ $contact->country }}</p>

<a href="{{ route('contacts.index') }}">Retour</a>
</div>

</body>
</html>
