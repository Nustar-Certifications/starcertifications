/* 

 * To change this license header, choose License Headers in Project Properties.

 * To change this template file, choose Tools | Templates

 * and open the template in the editor.

 */





//login validation



$(document).ready(function () {

    $('#login').validate({

        rules: {

            username: {

                required: true

            },

            password: {

                required: true

            }



        },

        message: {

            username: {

                required: 'username cant be empty'

            },

            password: {

                required: 'Password cant be empty'

            }

        },

        highlight: function (element) {

            var id_attr = "#" + $(element).attr("id") + "1";

            $(element).closest('.form-group').removeClass('has-success').addClass('has-error');

            $(id_attr).removeClass('glyphicon-ok').addClass('glyphicon-remove');

        },

        unhighlight: function (element) {

            var id_attr = "#" + $(element).attr("id") + "1";

            $(element).closest('.form-group').removeClass('has-error').addClass('has-success');

            $(id_attr).removeClass('glyphicon-remove').addClass('glyphicon-ok');

        },

        submitHandler: function (form) {

            $.ajax({

                url: form.action,

                type: form.method,

                dataType: 'json',

                data: $(form).serialize(),

                beforeSend: showRequest,

                success: showResponse

            });

        }

    });





    $('#addCertification').validate({

        rules: {

            certificationNumber: {

                required: true,

                remote: {

                    url: window.location.origin + "/process/check_dublicate.php",

                }

            },

            companyName: {

                required: true,

                remote: {

                    url: window.location.origin + "/process/check_dublicate.php",

                }

            }





        },

        highlight: function (element) {

            var id_attr = "#" + $(element).attr("id") + "1";

            $(element).closest('.form-group').removeClass('has-success').addClass('has-error');

            $(id_attr).removeClass('glyphicon-ok').addClass('glyphicon-remove');

        },

        unhighlight: function (element) {

            var id_attr = "#" + $(element).attr("id") + "1";

            $(element).closest('.form-group').removeClass('has-error').addClass('has-success');

            $(id_attr).removeClass('glyphicon-remove').addClass('glyphicon-ok');

        },

        submitHandler: function (form) {

            $.ajax({

                url: form.action,

                type: form.method,

                dataType: 'json',

                data: $(form).serialize(),

                beforeSend: showRequest,

                success: showResponse

            });

        }

    });

    



    function showRequest(formData, jqForm, options) {

        $("button").prop('disabled', true);

        // openWaitDialog('Please Wait');

    }

    function showResponse(response, statusText, xhr, $form) {

        closeDialog();

        if (xhr.status == 200) {

            if (response.status) {

                $("button").remove();

                if (typeof (response.redirect) != 'undefined') {

                    if (response.dialogMsg != 'undefined') {

                        openWaitDialog(response.message);

                    }



                    location.href = response.redirect;

                }

            } else {

                $(".msg").html(

                        '<div class="alert alert-danger fade in"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>OOPS! </strong> ' + response.message + '</div>');

                $("button").prop('disabled', false);

            }

        } else {

            $(".msg").html('<div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>OOPS! </strong> Server respond with an error.</div>');

            $("button").prop('disabled', false);

            $("#submitFormLoader").hide();

        }

    }







});







function editBox(id) {
    $.ajax({
        url: window.location.origin + '/process/certified-client-edit.php',
        type: 'POST',
        dataType: 'json',
        data: {id: id, method: 'singleDetail'},

        beforeSend: function () {
            $('.overlay').removeClass('hidden');
            $('input[type="text"], textarea').val('');
            $("#editBox").modal('show');
        },

        success: function (resp) {
            $('.overlay').addClass('hidden');

            if (resp.status) {
                var data = resp.data || resp.message;

                $('#certificationTitle').html(data.certificationNumber);
                $('#certificationNumber').val(data.certificationNumber);
                $('#companyName').val(data.companyName);
                $('#address').val(data.address);
                $('#scheme').val(data.scheme);
                $('#standard').val(data.standard);
                $('#editId').val(data.id);

                var parts = data.validTill.split('-');
                $('#validTill').val(parts[2]+'/'+parts[1]+'/'+parts[0]);

            } else {
                $('#editCertification').hide();
                $('.msg').html('<div class="alert alert-danger"><strong>Error!</strong> '+resp.message+'</div>');
            }
        }
    });
}





