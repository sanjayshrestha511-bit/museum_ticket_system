<!DOCTYPE html>
<html>
<head>
    <title>Museum Ticketing System</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial; padding: 20px; }
        #ticket { display: none; border: 1px solid #000; padding: 20px; margin-top: 20px; }
        @media print {
            body * { visibility: hidden; }
            #ticket, #ticket * { visibility: visible; }
            #ticket { position: absolute; left: 0; top: 0; }
        }
    </style>
</head>
<body>

<h2>Ticket Booking System</h2>

<form id="ticketForm">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Age: <input type="number" name="age" required></label><br><br>
    <label><input type="checkbox" name="student"> I have a student ID</label><br>
    <label><input type="checkbox" name="senior"> I am a senior citizen (60+)</label><br><br>
    <button type="submit">Get Ticket</button>
</form>

<div id="ticket"></div>

<script>
$('#ticketForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: 'process_ticket.php',
        method: 'POST',
        data: $(this).serialize(),
        success: function(data) {
            $('#ticket').html(data).show();
        }
    });
});

function printTicket() {
    window.print();
}
</script>

</body>
</html>
