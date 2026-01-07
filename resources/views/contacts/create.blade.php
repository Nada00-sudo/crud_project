<!DOCTYPE html>
<html>
<head>
    <title>Ajouter</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        h2 { text-align:center; }
        form { background:white; padding:20px; width:400px; margin:auto; border-radius:5px; }
        input, button { width:100%; padding:8px; margin-bottom:10px; }
        button { background:#28a745; color:white; border:none; }
    </style>
</head>
<body>

<h2>Ajouter un contact</h2>

<form method="POST" action="{{ route('contacts.store') }}">
@csrf
<input name="first_name" placeholder="First name">
<input name="last_name" placeholder="Last name">
<input name="email" placeholder="Email">
<input name="job_title" placeholder="Job title">
<input name="city" placeholder="City">
<input name="country" placeholder="Country">
<button>Ajouter</button>
</form>

</body>
</html>
