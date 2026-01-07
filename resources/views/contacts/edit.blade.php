<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        form { background:white; padding:20px; width:400px; margin:auto; }
        input, button { width:100%; padding:8px; margin-bottom:10px; }
        button { background:#ffc107; border:none; }
    </style>
</head>
<body>

<h2 style="text-align:center">Modifier contact</h2>

<form method="POST" action="{{ route('contacts.update',$contact->id) }}">
@csrf
@method('PUT')
<input name="first_name" value="{{ $contact->first_name }}">
<input name="last_name" value="{{ $contact->last_name }}">
<input name="email" value="{{ $contact->email }}">
<input name="job_title" value="{{ $contact->job_title }}">
<input name="city" value="{{ $contact->city }}">
<input name="country" value="{{ $contact->country }}">
<button>Update</button>
</form>

</body>
</html>
