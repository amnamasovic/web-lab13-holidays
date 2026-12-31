function showHolidays() {
  $.ajax({ url: 'api/holidays.php', data: { country: $('#country').val() }, dataType: 'json' })
    .done(function (holidays) {
      $('#result').empty();
      holidays.forEach(function (h) {
        $('#result').append($('<li class="list-group-item">').text(h.date + ' – ' + h.name));
      });
    })
    .fail(function () {
      $('#result').text('Something went wrong.');
    });
}

$('#country').on('change', showHolidays);
showHolidays();
