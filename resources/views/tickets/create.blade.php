<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Ticket жіберу</title>
</head>
<body>

<h1>Ticket жіберу</h1>

<form method="POST" action="/tickets">
    @csrf

    <div>
        <label>Тақырып</label><br>
        <input type="text" name="title">
    </div>

    <br>

    <div>
        <label>Хабарлама</label><br>
        <textarea name="message"></textarea>
    </div>

    <br>

    <button type="submit">Жіберу</button>
</form>

</body>
</html>
