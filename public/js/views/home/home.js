function contact_form_submit($obj){
    form = $($obj.form);
    objValidator = form.validate();
   if (!form.valid()) {
        $.errorAlert('¡Debes completar correctamente el formulario!',false);
    } else {
        $($obj).button('loading');
        var url = baseUrl + 'sendContactForm';
        var data = form.serialize();
        axios.post(url, data)
            .then((response) => {
                if (response.data) {
                    if (!response.data.error) {
                        $($obj).button('reset');
                        $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                            $obj.form.reset();
                        }, true, 'ok',false);
                    } else {
                        $($obj).button('reset');
                        $.alert(response.data.msg);
                    }
                }
            })
            .catch(error => {
                $($obj).button('reset');
                console.log(error.response)
            });

    }
}
