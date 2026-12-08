$('#nm_barang').on('change', function() {
                var id_b = $(this).val();
                $.ajax({  
                    url: "/inventory_cbt/sat_item/"+id_b,  
                    method:"GET",   
                    dataType:"json",  
                    success:function(data){ 
                        console.log(data);
                        $('#sat_list').val(data);
                        }  
                });
            }); 