<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        h2 { text-align:center; }
        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:10px; border-bottom:1px solid #ddd; }
        th { background:#333; color:white; }
        a { background:#007bff; color:white; padding:6px 10px; text-decoration:none; border-radius:4px; }
        .actions { display:flex; gap:5px; }
        button { background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:4px; cursor:pointer; }
    </style>
</head>
<body>

<h2>Liste des contacts</h2>

<a href="{{ route('contacts.create') }}">Ajouter un contact</a>

<table>
<tr>
    <th>First</th><th>Last</th><th>Email</th><th>Job</th><th>City</th><th>Country</th><th>Actions</th>
</tr>

@foreach($contacts as $contact)
<tr>
    <td>{{ $contact->first_name }}</td>
    <td>{{ $contact->last_name }}</td>
    <td>{{ $contact->email }}</td>
    <td>{{ $contact->job_title }}</td>
    <td>{{ $contact->city }}</td>
    <td>{{ $contact->country }}</td>
    <td class="actions">
        <a href="{{ route('contacts.show',$contact->id) }}">Show</a>
        <a href="{{ route('contacts.edit',$contact->id) }}">Edit</a>
        <form method="POST" action="{{ route('contacts.destroy',$contact->id) }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

</body>
</html>
