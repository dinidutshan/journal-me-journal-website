var apiKey1 = 'f420290ac84a7820b1370f5fa0febd';
$.ajax({
    url: ' http://localhost/projects/plugingselling/allplugins.php',
    type: 'POST',
    data: {
        apiKey1: apiKey1
    },
    success: function (response) {
        $('#output').html(response);
    },
    error: function (xhr, status, error) {
        console.error(error);
    }
})