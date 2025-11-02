$(document).ready(() => {
    const addupdt = document.querySelector('.add');
    const del = document.querySelector('.delete');
    const openFormButton = document.querySelector('.table-menu button');
    const closeFormButton = document.querySelector('img.closeAdd');
    const closedelbutton = document.querySelector('.no');
    const realButtonFile = document.getElementById('image');
    const prodNameRegex = /^[A-Za-z\s.\-()]{2,50}$/;
    let formState = 'add';

    $('#img-custom').on('click', function () {
        realButtonFile.click();
        $('#image').on('change', function () {
            if(realButtonFile.value){
                $('#filename').html(realButtonFile.value.match(/[\/\\]([\w\d\s\.\-\(\)]+)$/)[1]);
                if ($('#img-error').css('display') !== 'none') {
                    $('#img-error').fadeOut(500, function () {
                        $('#img-error').html('');
                    });
                }
            }else{
                $('#filename').html('No file choosen, yet.');
            }
        })
    })

    function openDel(prodName){
        $('.delete').hide();
        $('.prod-selected').text(prodName);
        del.showModal();
        $('.delete').fadeIn(250);
    }
    function closeDel() {
        $('.delete').fadeOut(250);
        setTimeout(function () {
            del.close();
        })
    }

    closedelbutton.addEventListener('click', closeDel);
    del.addEventListener('click', function (e) {
        if (e.target == del) {
            closeDel();
        }
    });


    function openAddUpd() {
        $('.add').hide();
        if(formState != 'add') {
            $('#img-group').hide();
            document.querySelector('#img-group #image').disabled = true;
        }
        addupdt.showModal();
        $('.add').fadeIn(250);
    }
    function closeAddUpd() {
        $('.add').fadeOut(250);
        setTimeout(function() {
            addupdt.close();
            $('#img-group').show();
        },250)
        $('.addHeader h2').text('Add Product');
        $('#prodName').val(null);
        $('#prodType option').each( function (){
            $(this).removeAttr('selected');
        });
        $('#prodUnit option').each( function (){
            $(this).removeAttr('selected');
        });
        $('#quantity').val(null);
        $('#price').val(null);
        $('.add-edit-error').html('');
        $('.add-edit-error').each( function () {
            if($(this).css('display') != 'none') {
                $(this).hide();
            }
        });
        $('#filename').html('No file choosen, yet.');
        $('.submit-btn').val('Add Update');
        document.querySelector('#img-group #image').disabled = false;
        realButtonFile.value = null;
        document.querySelector('form.product-form').reset();
    }

    openFormButton.addEventListener('click', function (){
       formState = 'add';
       openAddUpd();
    });
    closeFormButton.addEventListener('click', closeAddUpd)
    addupdt.addEventListener('click', function(e) {
        if(e.target == addupdt) {
            closeAddUpd();
        }
    })
    function fillAndOpen(data) {
        $('.addHeader h2').text('Update Product');
        $('#prodName').val(data.name);
        $('#prodType option').each( function (){
            if($(this).val()==data.type) {
                $(this).attr('selected','selected');
            }
        });
        $('#prodUnit option').each( function (){
            if($(this).val()==data.unit) {
                $(this).attr('selected','selected');
            }
        });
        $('#quantity').val(data.quantity);
        $('#price').val(data.price);
        $('.submit-btn').val('Update');
        openAddUpd();
    }
    $(document).on('click','button.updt' ,function ()
        {
            prod_id = $(this).closest('tr').find('td:first-of-type').text();
            formState = 'update';
            $.get({
                url: '/admin/products/one',
                data: {
                    id : prod_id
                },
                dataType: 'json',
                success: function (response) {
                    fillAndOpen(response);
                },
                error: function (){
                    console.log('error occured');
                }
            })
        }
    );

    $(document).on('click','button.del' ,function ()
        {
            prod_id = $(this).closest('tr').find('td:first-of-type').text();
            $.get({
                url: '/admin/products/one',
                data: {
                    id : prod_id
                },
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    openDel(response.name);
                },
                error: function (){
                    console.log('error occured');
                }
            })
        }
    );
    $(document).on('click','button.yes' ,function () {
            let form = $('<form>', {
                method: 'POST',
                action: '/admin/products/delete',
                style: 'display:none'
            }).append($('<input>', {
                    type: 'hidden',
                    name: 'id',
                    value: prod_id,
                })
            );
            $('body').append(form);
            form.submit();
        }
    );

    function valid() {
        let isValid = true;
        if(!prodNameRegex.test($('#prodName').val().trim())){
            $('#name-error').html('Invalid product Name');
            $('#name-error').fadeIn(500);
            isValid = false;
        } else {
            if ($('#name-error').css('display') !== 'none') {
                $('#name-error').fadeOut(500, function () {
                    $('#name-error').html('');
                });
            }
        }
        if($('#prodType').val() === '') {
            $('#type-error').html('Select one product type');
            $('#type-error').fadeIn(500);
            isValid = false;
        } else {
            if ($('#type-error').css('display') !== 'none') {
                $('#type-error').fadeOut(500, function () {
                    $('#type-error').html('');
                });
            }
        }
        if($('#prodUnit').val() === '') {
            $('#unit-error').html('Select one product unit');
            $('#unit-error').fadeIn(500);
            isValid = false;
        } else {
            if ($('#unit-error').css('display') !== 'none') {
                $('#unit-error').fadeOut(500, function () {
                    $('#unit-error').html('');
                });
            }
        }
        if($('#quantity').val().trim() === '' || isNaN($('#quantity').val().trim()) || Number($('#quantity').val().trim()) < 0) {
            $('#qt-error').html('Quantity must be a number and not negative');
            $('#qt-error').fadeIn(500);
            isValid = false;
        } else {
            if ($('#qt-error').css('display') !== 'none') {
                $('#qt-error').fadeOut(500, function () {
                    $('#qt-error').html('');
                });
            }
        }
        if($('#price').val().trim() === '' || isNaN($('#price').val().trim()) || Number($('#price').val().trim()) < 0) {
            $('#price-error').html('Price must be a number and not negative');
            $('#price-error').fadeIn(500);
            isValid = false;
        } else {
            if ($('#price-error').css('display') !== 'none') {
                $('#price-error').fadeOut(500, function () {
                    $('#price-error').html('');
                });
            }
        }

        return isValid;
    }

    function validWithImg() {
        let isValid1 = valid();
        let isValid2 = true;

        if($('#image').val() === '' || $('#image').val() === null) {
            $('#img-error').html('Upload an image file');
            $('#img-error').fadeIn(500);
            isValid2 = false;
        }else {
            if ($('#img-error').css('display') !== 'none') {
                $('#img-error').fadeOut(500, function () {
                    $('#img-error').html('');
                });
            }
        }
        if(isValid1 && isValid2) {
            return true;
        } else {
            return false;
        }
    }


    $('form.product-form').on('submit',function (e){
        e.preventDefault();
        if(formState === 'add') {
            let isValid = validWithImg();
            if(isValid === true) {
                $.post(
                    {
                        url: '/admin/products/check',
                        data: {
                            prodName: $('#prodName').val().trim()
                        },
                        dataType: 'json',
                        success: function (response) {
                            if(response.status === true) {
                                    $('.same-container p').html('Product with the same name already exist');
                                    $('.same-container').fadeIn(1500);
                                    $('.same-container').fadeOut(1500);
                            } else {
                                $(this).off('submit').submit();
                            }
                        },
                        error: function (error) {
                            console.log(error)
                        }
                    }
                )
            }
        }
        else {
            let isValid = valid();
            if(isValid === true) {
                $(this).attr('action','/admin/products/update');
                $(this).append('<input name="id" value="'+prod_id+'" hidden/>')
                $(this).off('submit').submit();
            }
        }
    })
})