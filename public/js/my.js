$(document).ready(function () {
    var date = new Date();
    var currentDate = date.toISOString().substring(0,10);
    var currentTime = date.toISOString().substring(11,16);
    document.getElementById('datetime').value = currentDate;


    const LangFlag = ["ua", "pl", "tr", "ru", "by", "lv", "lt", "de", "kz"]
    let input = document.querySelector("#phone_inp");
    let iti = intlTelInput(input, {
        initialCountry: "ua",
        onlyCountries: LangFlag,
        separateDialCode: true,
        autoHideDialCode: false,
        nationalMode: false,
        utilsScript: "/libs/intl-tel-input/build/js/utils.js",
    });

    input.addEventListener("countrychange", function () {
        $('#pnoneHidden').val(iti.getNumber()) ;
        if (iti.isValidNumber()) {
            $('#info_order_btn').prop('disabled',false);
        } else {
            $('#info_order_btn').prop('disabled',true);
        }
    });
    input.addEventListener("input", function () {
        $('#pnoneHidden').val(iti.getNumber()) ;
        if (input.value.trim()) {
            if (iti.isValidNumber()) {
                // валидный номер
                $('#info_order_btn').prop('disabled',false);
            } else {
                $('#info_order_btn').prop('disabled',true);
            }
        }
    });

});
