
// error Validate //
function  loopErrors(errors){
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').remove();
    $('.validate-menu_list').addClass('is-valid');
     if(errors==undefined){
        return;
     }
    for (error in errors) {
    $(`[name=${error}]`).addClass('is-invalid');
    if($(`[name=${error}]`).hasClass('select2')){
    $(`<span class="error invalid-feedback">${errors[error][0]}</span>`)
    .insertAfter($(`[name=${error}]`).next());
    }else{
    $(`<span class="error invalid-feedback">${errors[error][0]}</span>`)
    .insertAfter($(`[name=${error}]`));
    }
  
     }
     
    }

function nofity(message,type){
    let title='';
    switch (type) {
        case 'success':
        title='fas fa-check';
            break;
        case 'danger':
        title='fa fa-times';
            break;
        default:
            break;
    }
    $.notify({
            // options
            icon: `${title}`,
            message: `${message}`,
        },
        {
            type: `${type}`,
            placement: {
            from: 'top',
            align: 'center',
        },
    });
}
// end scripts //