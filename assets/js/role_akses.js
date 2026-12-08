// get data role akses // 
var route = $('[name=route]').attr('content');
// console.log(route);
$.get('get_menu_id/'+route)
.done((response) => {
    var btn_create = response.create;
    var btn_edit = response.edit;
    if(btn_create){ $('.btn-create').prop("disabled", "disabled");}
    if(btn_edit == 0){ 
        //
    }
})
.fail((errors) => {
    console.log(errors);
});