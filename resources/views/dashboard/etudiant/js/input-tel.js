document.addEventListener("DOMContentLoaded", function () {
    var input = document.querySelector("#telephone");
    window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: function (success, failure) {
            fetch("https://ipinfo.io/json?token=<YOUR_TOKEN>", {
                mode: 'cors'
            }).then(function (resp) {
                return resp.json();
            }).then(function (resp) {
                success(resp.country);
            }).catch(function () {
                success("us");
            });
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"
    });
});
